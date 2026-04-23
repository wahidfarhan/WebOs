<?php
ob_start(); // Buffer output to prevent accidental headers or whitespace from breaking JSON
error_reporting(E_ALL);
ini_set('display_errors', 1); // Temporarily enable error display for debugging

session_start();

// Global Error Handler to catch 500 errors and return them as JSON
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) return;
    echo json_encode([
        'success' => false,
        'error' => "PHP Error: $errstr in $errfile on line $errline"
    ]);
    exit;
});

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== NULL && ($error['type'] === E_ERROR || $error['type'] === E_PARSE || $error['type'] === E_COMPILE_ERROR)) {
        echo json_encode([
            'success' => false,
            'error' => "PHP Fatal Error: " . $error['message'] . " in " . $error['file'] . " on line " . $error['line']
        ]);
        exit;
    }
});

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$username = preg_replace('/[^a-zA-Z0-9_-]/', '', $_SESSION['username']);

// Use purely relative path to avoid absolute path issues between Windows and Linux
$userBaseDir = '../users/' . $username;

if (!is_dir($userBaseDir)) {
    @mkdir($userBaseDir, 0777, true);
}

// Ensure critical folders exist
$criticalFolders = ['Desktop', 'Documents', 'Images', 'Music', 'Videos', 'Shared', '.trash'];
foreach($criticalFolders as $fold) {
    $fPath = $userBaseDir . '/' . $fold;
    if(!is_dir($fPath)) @mkdir($fPath, 0755, true);
}

$action = $_GET['action'] ?? '';
$inputData = json_decode(file_get_contents('php://input'), true);

function resolveUserPath($baseDir, $path) {
    // Normalize slashes
    $path = str_replace('\\', '/', $path);
    
    // Split path into segments and filter out traversal attempts
    $segments = explode('/', $path);
    $safeSegments = [];
    foreach($segments as $segment) {
        // Strictly block '.' and '..' segments
        if ($segment === '.' || $segment === '..') continue;
        $safeSegments[] = $segment;
    }
    $safePath = implode('/', $safeSegments);
    
    // Protection: Prevent returning the base directory or top-level critical folders for destructive actions
    // (though this function is used for reading too, destructive actions should check if the path is a root folder)
    
    if(empty($safePath) || $safePath === '/') {
       return realpath($baseDir);
    }
    
    $full = rtrim($baseDir, '/') . '/' . ltrim($safePath, '/');
    return $full;
}

function isProtectedPath($path, $userBaseDir) {
    $realPath = realpath($path);
    $realUserBase = realpath($userBaseDir);
    
    if ($realPath === $realUserBase) return true;
    
    $critical = ['Desktop', 'Documents', 'Images', 'Music', 'Videos', 'Shared', '.trash'];
    foreach($critical as $folder) {
        if ($realPath === realpath($userBaseDir . '/' . $folder)) return true;
    }
    
    return false;
}

function getFileIcon($filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $icons = [
        'folder' => 'fa-folder',
        'txt' => 'fa-file-lines',
        'js' => 'fa-file-code',
        'css' => 'fa-file-code',
        'html' => 'fa-file-code',
        'php' => 'fa-file-code',
        'json' => 'fa-file-code',
        'png' => 'fa-image',
        'jpg' => 'fa-image',
        'jpeg' => 'fa-image',
        'gif' => 'fa-image',
        'webp' => 'fa-image',
        'mp3' => 'fa-music',
        'wav' => 'fa-music',
        'ogg' => 'fa-music',
        'mp4' => 'fa-video',
        'avi' => 'fa-video',
        'mov' => 'fa-video',
        'pdf' => 'fa-file-pdf',
        'doc' => 'fa-file-word',
        'docx' => 'fa-file-word',
        'xls' => 'fa-file-excel',
        'xlsx' => 'fa-file-excel',
        'zip' => 'fa-file-zipper',
        'rar' => 'fa-file-zipper'
    ];
    return $icons[$ext] ?? 'fa-file';
}

function isSafeExtension($filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $unsafe = ['php', 'phtml', 'php3', 'php4', 'php5', 'phps', 'phar', 'cgi', 'pl', 'exe', 'sh', 'bat', 'cmd', 'vbs', 'jar', 'com', 'msi'];
    return !in_array($ext, $unsafe);
}

function rrmdir($dir) {
    if (is_dir($dir)) {
        $objects = scandir($dir);
        foreach ($objects as $object) {
            if ($object != "." && $object != "..") {
                $fullPath = $dir . DIRECTORY_SEPARATOR . $object;
                if (is_dir($fullPath) && !is_link($fullPath)) {
                    rrmdir($fullPath);
                } else {
                    if (!@unlink($fullPath)) {
                        usleep(100000);
                        @unlink($fullPath);
                    }
                }
            }
        }
        if (!@rmdir($dir)) {
            usleep(100000);
            return @rmdir($dir);
        }
        return true;
    }
    return false;
}

function makeBreadcrumb($path, $baseDir) {
    $parts = array_filter(explode('/', $path));
    $crumb = [];
    $currentPath = '';
    
    foreach ($parts as $part) {
        $currentPath .= ($currentPath ? '/' : '') . $part;
        $crumb[] = ['name' => $part, 'path' => $currentPath];
    }
    
    return $crumb;
}

switch ($action) {
    case 'list':
        $path = $_GET['path'] ?? '.';
        $realPath = resolveUserPath($userBaseDir, $path);

        // Auto-create Desktop if it's missing for this user
        if ($path === 'Desktop' && $realPath === false) {
            $targetDesktop = $userBaseDir . '/Desktop';
            if(!is_dir($targetDesktop)) {
                mkdir($targetDesktop, 0777, true);
                $realPath = $targetDesktop;
            }
        }

        if ($realPath === false || !is_dir($realPath)) {
            echo json_encode([
                'success' => false, 
                'error' => 'Invalid directory: ' . $path,
                'debug_path' => $realPath,
                'debug_base' => $userBaseDir,
                'debug_exists' => file_exists($userBaseDir)
            ]);
            exit;
        }

        $files = [];
        $scanned = scandir($realPath);
        
        require_once 'db.php';
        $userId = $_SESSION['user_id'];
        
        foreach ($scanned as $f) {
            if (trim($f, '.') === '') continue;

            $fullPath = $realPath . '/' . $f;
            // Use a more robust relative path calculation
            $relPath = '';
            if (strncasecmp($fullPath, $userBaseDir, strlen($userBaseDir)) === 0) {
                $relPath = substr($fullPath, strlen($userBaseDir));
            }
            $relPath = trim(str_replace('\\', '/', $relPath), '/');
            if (empty($relPath)) $relPath = '.';

            $type = is_dir($fullPath) ? 'dir' : 'file';
            $stats = stat($fullPath);
            
            $fileData = [
                'name' => $f,
                'type' => $type,
                'icon' => $type === 'dir' ? 'fa-folder' : getFileIcon($f),
                'path' => $relPath,
                'size' => $stats['size'],
                'modified' => date("Y-m-d H:i:s", $stats['mtime']),
                'created' => date("Y-m-d H:i:s", $stats['ctime'])
            ];
            
            if($type === 'file' && $stats['size'] > 0 && $stats['size'] < 30000) {
                $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                if(in_array($ext, ['png','jpg','jpeg','gif','webp'])) {
                    $mime = $ext === 'jpg' ? 'jpeg' : $ext;
                    $data = base64_encode(file_get_contents($fullPath));
                    $fileData['thumbnail'] = 'data:image/' . $mime . ';base64,' . $data;
                }
            }
            
            if($type === 'file') {
                $stmt = $db->prepare("SELECT token, expires_at FROM public_links WHERE user_id = :uid AND file_path = :path AND (expires_at > DATETIME('now') OR expires_at IS NULL)");
                $stmt->execute([':uid' => $userId, ':path' => $relPath]);
                $share = $stmt->fetch(PDO::FETCH_ASSOC);
                if($share) {
                    $fileData['share_token'] = $share['token'];
                    $fileData['share_expires'] = $share['expires_at'];
                }
            }
            
            $files[] = $fileData;
        }

        usort($files, function($a, $b) {
            if ($a['type'] === $b['type']) {
                return strcasecmp($a['name'], $b['name']);
            }
            return $a['type'] === 'dir' ? -1 : 1;
        });

        $breadcrumb = makeBreadcrumb($path === '.' ? '/root' : $path, $userBaseDir);
        array_unshift($breadcrumb, ['name' => 'Home', 'path' => '.']);

        echo json_encode([
            'success' => true, 
            'path' => $path,
            'breadcrumb' => $breadcrumb,
            'files' => $files
        ]);
        exit;

    case 'mkdir':
        $name = $inputData['name'] ?? '';
        
        if(empty($name)) {
            echo json_encode(['success' => false, 'error' => 'No folder name']);
            exit;
        }
        
        $targetPath = str_replace(['../', '..\\'], '', $name);
        // Validate parent directory
        $parentPath = dirname($targetPath);
        $realParent = resolveUserPath($userBaseDir, $parentPath);
        
        if($realParent) {
            $fullPath = $userBaseDir . '/' . ltrim($targetPath, '/');
            if(!is_dir($fullPath)) {
                if(mkdir($fullPath, 0777, true)) {
                    echo json_encode(['success' => true, 'path' => $targetPath]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Could not create folder']);
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'Folder already exists']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid path']);
        }
        exit;

    case 'upload':
        if (!isset($_FILES['files'])) {
            echo json_encode(['success' => false, 'error' => 'No files uploaded']);
            exit;
        }
        
        $path = $_POST['path'] ?? '.';
        clearstatcache();
        $realTargetDir = resolveUserPath($userBaseDir, $path);
        
        if(!$realTargetDir || !is_dir($realTargetDir)) {
            $fullPath = $userBaseDir . '/' . $path;
            if(!is_dir($fullPath)) {
                mkdir($fullPath, 0777, true);
            }
            clearstatcache();
            $realTargetDir = $fullPath;
        }
        
        if(!$realTargetDir || !is_dir($realTargetDir)) {
            echo json_encode(['success' => false, 'error' => 'Invalid upload directory']);
            exit;
        }
        
        $uploadCount = 0;
        $uploadedFiles = [];
        foreach ($_FILES['files']['name'] as $key => $name) {
            if ($_FILES['files']['error'][$key] === UPLOAD_ERR_OK) {
                $tmpName = $_FILES['files']['tmp_name'][$key];
                $cleanName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $name);
                
                if(!isSafeExtension($cleanName)) continue;
                
                $ext = strtolower(pathinfo($cleanName, PATHINFO_EXTENSION));
                if(in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeType = finfo_file($finfo, $tmpName);
                    finfo_close($finfo);
                    if(strpos($mimeType, 'image/') !== 0) continue;
                }
                
                $destination = $realTargetDir . '/' . $cleanName;
                
                if (move_uploaded_file($tmpName, $destination)) {
                    $uploadCount++;
                    $uploadedFiles[] = ['name' => $cleanName, 'path' => $path . '/' . $cleanName];
                }
            }
        }
        
        echo json_encode(['success' => true, 'count' => $uploadCount, 'files' => $uploadedFiles]);
        exit;

    case 'read':
        $path = $_GET['path'] ?? '';
        if(empty($path)) {
            echo json_encode(['success' => false, 'error' => 'No file specified']);
            exit;
        }
        
        $realPath = resolveUserPath($userBaseDir, $path);
        if ($realPath === false || !is_file($realPath)) {
            echo json_encode(['success' => false, 'error' => 'File not found']);
            exit;
        }

        $content = file_get_contents($realPath);
        echo json_encode(['success' => true, 'content' => $content]);
        exit;

    case 'write':
        $path = $inputData['path'] ?? '';
        $content = $inputData['content'] ?? '';
        $type = $inputData['type'] ?? '';
        
        if(!empty($path) && !isSafeExtension($path)) {
            echo json_encode(['success' => false, 'error' => 'Security Error: File type restricted.']);
            exit;
        }
        
        if(empty($path)) {
             $path = 'New_File_' . time() . '.txt';
        }

        if($type === 'image') {
            $path = preg_replace('/[^a-zA-Z0-9_.\-]/', '', $path);
            $realPath = $userBaseDir . '/' . $path;
            
            $imgDir = $userBaseDir . '/Images';
            if(!is_dir($imgDir)) mkdir($imgDir, 0777, true);
            
            if(strpos($path, '/') !== false) {
                $fullDir = $userBaseDir . '/' . dirname($path);
                if(!is_dir($fullDir)) mkdir($fullDir, 0777, true);
            }
            
            if(file_put_contents($realPath, $content) !== false) {
                echo json_encode(['success' => true, 'path' => $path]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Could not save image']);
            }
            exit;
        }

        if(strpos($path, 'C:/WebOS_Files/') === 0) {
            $externalPath = str_replace('C:/WebOS_Files/', dirname(__DIR__) . '/C_WebOS_Files/', $path);
            $externalDir = dirname($externalPath);
            if(!is_dir($externalDir)) mkdir($externalDir, 0777, true);
            if(file_put_contents($externalPath, $content) !== false) {
                echo json_encode(['success' => true, 'path' => $path]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Could not write file']);
            }
            exit;
        }
        
        $realPath = resolveUserPath($userBaseDir, $path);
        if ($realPath === false) {
            $parentDirRel = dirname($path);
            $realParent = resolveUserPath($userBaseDir, $parentDirRel);
            
            if($realParent) {
                if(!is_dir($realParent)) mkdir($realParent, 0777, true);
                $realPath = $userBaseDir . '/' . ltrim($path, '/');
            } else {
                echo json_encode(['success' => false, 'error' => 'Invalid path']);
                exit;
            }
        }

        if (file_put_contents($realPath, $content) !== false) {
            echo json_encode(['success' => true, 'path' => $path]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Could not write file']);
        }
        exit;

    case 'delete':
        $path = $inputData['path'] ?? '';
        
        if(empty($path)) {
            echo json_encode(['success' => false, 'error' => 'No path specified']);
            exit;
        }
        
        $realPath = resolveUserPath($userBaseDir, $path);
        if($realPath === false || !file_exists($realPath)) {
            echo json_encode(['success' => false, 'error' => 'File not found']);
            exit;
        }
        
        if(is_dir($realPath)) {
            if(rrmdir($realPath)) {
                echo json_encode(['success' => true]);
            } else {
                $err = error_get_last();
                echo json_encode(['success' => false, 'error' => 'Could not delete folder. ' . ($err['message'] ?? 'Check permissions.')]);
            }
        } else {
            if(unlink($realPath)) {
                echo json_encode(['success' => true]);
            } else {
                $err = error_get_last();
                echo json_encode(['success' => false, 'error' => 'Could not delete file. ' . ($err['message'] ?? 'Check permissions.')]);
            }
        }
        exit;

    case 'rename':
        $path = $inputData['path'] ?? '';
        $newName = $inputData['newName'] ?? '';
        
        if(empty($path) || empty($newName)) {
            echo json_encode(['success' => false, 'error' => 'Missing path or name']);
            exit;
        }
        
        $realPath = resolveUserPath($userBaseDir, $path);
        if($realPath === false || !file_exists($realPath)) {
            echo json_encode(['success' => false, 'error' => 'File not found']);
            exit;
        }
        
        $newName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $newName);
        
        if(!isSafeExtension($newName)) {
            echo json_encode(['success' => false, 'error' => 'Security Error: Cannot rename to restricted file type.']);
            exit;
        }
        
        $newPath = dirname($realPath) . '/' . $newName;
        
        if(rename($realPath, $newPath)) {
            echo json_encode(['success' => true, 'newPath' => dirname($path) . '/' . $newName]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Rename failed']);
        }
        exit;

    case 'copy':
        $source = $inputData['source'] ?? '';
        $target = $inputData['target'] ?? '';
        
        if(empty($source) || empty($target)) {
            echo json_encode(['success' => false, 'error' => 'Missing source or target']);
            exit;
        }
        
        $realSource = resolveUserPath($userBaseDir, $source);
        $realTargetDir = resolveUserPath($userBaseDir, $target);
        
        if(!$realSource || !file_exists($realSource)) {
            echo json_encode(['success' => false, 'error' => 'Source file not found']);
            exit;
        }
        
        if(!$realTargetDir || !is_dir($realTargetDir)) {
            echo json_encode(['success' => false, 'error' => 'Target directory not found']);
            exit;
        }
        
        $fileName = basename($realSource);
        $newPath = $realTargetDir . '/' . $fileName;
        
        if(is_dir($realSource)) {
            function recurseCopy($src, $dst) {
                if(is_dir($src)) {
                    mkdir($dst, 0777, true);
                    $files = scandir($src);
                    foreach($files as $file) {
                        if($file !== '.' && $file !== '..') {
                            recurseCopy($src . '/' . $file, $dst . '/' . $file);
                        }
                    }
                } else {
                    copy($src, $dst);
                }
            }
            if(recurseCopy($realSource, $newPath)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Copy failed']);
            }
        } else {
            if(copy($realSource, $newPath)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Copy failed']);
            }
        }
        exit;

    case 'move':
        $source = $inputData['source'] ?? '';
        $target = $inputData['target'] ?? '';
        
        if(empty($source) || empty($target)) {
            echo json_encode(['success' => false, 'error' => 'Missing source or target']);
            exit;
        }
        
        $realSource = resolveUserPath($userBaseDir, $source);
        $realTargetDir = resolveUserPath($userBaseDir, $target);
        
        if(!$realSource || !$realTargetDir || !is_dir($realTargetDir)) {
            echo json_encode(['success' => false, 'error' => 'Invalid source or target']);
            exit;
        }

        // Protection: Block moving/deleting system folders
        if (isProtectedPath($realSource, $userBaseDir)) {
            echo json_encode(['success' => false, 'error' => 'System folder cannot be modified']);
            exit;
        }
        
        $fileName = basename($realSource);
        $finalPath = $realTargetDir . '/' . $fileName;
        
        if(rename($realSource, $finalPath)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Move failed']);
        }
        exit;

    case 'download':
        $path = $_GET['path'] ?? '';
        if(empty($path)) exit;
        
        $realPath = resolveUserPath($userBaseDir, $path);
        if ($realPath === false || !is_file($realPath)) exit;
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $realPath);
        finfo_close($finfo);
        
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($realPath));
        readfile($realPath);
        exit;

    case 'info':
        $path = $_GET['path'] ?? '';
        if(empty($path)) {
            echo json_encode(['success' => false, 'error' => 'No path specified']);
            exit;
        }
        
        $realPath = resolveUserPath($userBaseDir, $path);
        if($realPath === false || !file_exists($realPath)) {
            echo json_encode(['success' => false, 'error' => 'File not found']);
            exit;
        }
        
        $stats = stat($realPath);
        $info = [
            'path' => $path,
            'name' => basename($realPath),
            'type' => is_dir($realPath) ? 'directory' : 'file',
            'size' => $stats['size'],
            'created' => date("Y-m-d H:i:s", $stats['ctime']),
            'modified' => date("Y-m-d H:i:s", $stats['mtime']),
            'accessed' => date("Y-m-d H:i:s", $stats['atime'])
        ];
        
        if(!is_dir($realPath)) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $info['mime'] = finfo_file($finfo, $realPath);
            finfo_close($finfo);
        }
        
        echo json_encode(['success' => true, 'info' => $info]);
        exit;

    case 'share':
        require_once 'db.php';
        $path = $inputData['path'] ?? '';
        if(empty($path)) {
            echo json_encode(['success' => false, 'error' => 'No file specified']);
            exit;
        }
        
        $token = bin2hex(random_bytes(16));
        $expires = date('Y-m-d H:i:s', time() + 86400);
        
        $stmt = $db->prepare("INSERT INTO public_links (user_id, file_path, token, expires_at) VALUES (:uid, :path, :token, :expires)");
        $stmt->execute([
            ':uid' => $_SESSION['user_id'],
            ':path' => $path,
            ':token' => $token,
            ':expires' => $expires
        ]);
        
        echo json_encode(['success' => true, 'token' => $token, 'expires' => $expires, 'url' => 'share.php?token=' . $token]);
        exit;

    case 'unshare':
        require_once 'db.php';
        $path = $inputData['path'] ?? '';
        
        $stmt = $db->prepare("DELETE FROM public_links WHERE user_id = :uid AND file_path = :path");
        $stmt->execute([':uid' => $_SESSION['user_id'], ':path' => $path]);
        
        echo json_encode(['success' => true]);
        exit;

    case 'sys_stats':
        $total = disk_total_space(".");
        $free = disk_free_space(".");
        $used = $total - $free;
        echo json_encode([
            'success' => true,
            'total' => $total,
            'free' => $free,
            'used' => $used,
            'used_percent' => round(($used / $total) * 100, 1)
        ]);
        exit;

    case 'get_apps':
        require_once 'db.php';
        $stmt = $db->prepare("SELECT app_id FROM user_apps WHERE user_id = :uid");
        $stmt->execute([':uid' => $_SESSION['user_id']]);
        $apps = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if(empty($apps)) {
            $apps = ['explorer', 'notepad', 'browser', 'settings', 'calculator', 'clock', 'imageviewer', 'music', 'notes', 'calendar', 'terminal', 'sysinfo', 'taskmanager', 'weather', 'minesweeper', 'paint', 'mail', 'camera', 'pdfreader'];
            foreach($apps as $app) {
                 $db->prepare("INSERT OR IGNORE INTO user_apps (user_id, app_id) VALUES (:uid, :app)")->execute([':uid' => $_SESSION['user_id'], ':app' => $app]);
            }
        }
        
        echo json_encode(['success' => true, 'apps' => $apps]);
        exit;

    case 'toggle_app':
        require_once 'db.php';
        $appId = $inputData['appId'] ?? '';
        $installed = $inputData['installed'] ?? false;
        
        if($installed) {
            $stmt = $db->prepare("INSERT OR IGNORE INTO user_apps (user_id, app_id) VALUES (:uid, :app)");
        } else {
            $stmt = $db->prepare("DELETE FROM user_apps WHERE user_id = :uid AND app_id = :app");
        }
        $stmt->execute([':uid' => $_SESSION['user_id'], ':app' => $appId]);
        
        echo json_encode(['success' => true]);
        exit;

    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action: ' . $action]);
        exit;
}