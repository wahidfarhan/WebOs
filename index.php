<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebOS | Premium Desktop Experience</title>
    <!-- Use a modern, beautiful font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <style>
        /* Critical CSS for smooth loading and premium feel */
        :root {
            --glass-bg: rgba(20, 25, 40, 0.7);
            --glass-border: rgba(255, 255, 255, 0.12);
            --primary: #5b6df8;
        }
        
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: #0f0f1a; /* Fallback */
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        #lock-screen {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }

        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }

        /* Prevent flash of unstyled content */
        .hidden { display: none !important; }
    </style>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';</script>
</head>
<body>
    <!-- Lock / Auth Screen -->
    <div id="lock-screen" class="lock-screen">
        <div class="auth-container glass">
            <h2>Welcome to WebOS</h2>
            <div id="auth-tabs" class="auth-tabs">
                <button class="active" id="tab-login" onclick="os.switchTab('login')">Login</button>
                <button id="tab-register" onclick="os.switchTab('register')">New User</button>
            </div>
            
            <form id="auth-form" onsubmit="return false;">
                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="auth-username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="auth-password" placeholder="Password" required>
                </div>
                <button type="button" class="btn primary-btn" onclick="os.submitAuth()">Enter WebOS</button>
                <div id="auth-error" class="error-msg"></div>
            </form>
        </div>
    </div>

    <!-- Greeting Overlay (Shows on Login) -->
    <div id="greeting-overlay" class="hidden">
        <h1 class="greeting-text">Hi <span id="greeting-name"></span></h1>
    </div>

    <!-- Main Desktop (Initially hidden until authenticated) -->
    <div id="desktop" class="hidden">
        <div id="snap-preview"></div>
        <!-- Desktop Icons -->
        <div class="desktop-icon" style="top:20px;left:20px;" onclick="os.openApp('explorer')">
            <i class="fa-solid fa-folder-open icon-img folder-colors"></i>
            <span>File Explorer</span>
        </div>
        <div class="desktop-icon" style="top:20px;left:120px;" onclick="os.openApp('notepad')">
            <i class="fa-solid fa-file-lines icon-img text-colors"></i>
            <span>Notepad</span>
        </div>
        <div class="desktop-icon" style="top:20px;left:220px;" onclick="os.openApp('browser')">
            <i class="fa-solid fa-globe icon-img web-colors"></i>
            <span>Browser</span>
        </div>
        <div class="desktop-icon" style="top:20px;left:320px;" onclick="os.openApp('settings')">
            <i class="fa-solid fa-gear icon-img text-colors"></i>
            <span>Settings</span>
        </div>
        <div class="desktop-icon" style="top:20px;left:420px;" onclick="os.openApp('calculator')">
            <i class="fa-solid fa-calculator icon-img text-colors"></i>
            <span>Calculator</span>
        </div>
        <div class="desktop-icon" style="top:20px;left:520px;" onclick="os.openApp('clock')">
            <i class="fa-solid fa-clock icon-img web-colors"></i>
            <span>Clock</span>
        </div>
        <div class="desktop-icon" style="top:120px;left:20px;" onclick="os.openApp('imageviewer')">
            <i class="fa-solid fa-image icon-img folder-colors"></i>
            <span>Image Viewer</span>
        </div>
        <div class="desktop-icon" style="top:120px;left:120px;" onclick="os.openApp('music')">
            <i class="fa-solid fa-music icon-img web-colors"></i>
            <span>Music</span>
        </div>
        <div class="desktop-icon" style="top:120px;left:220px;" onclick="os.openApp('notes')">
            <i class="fa-solid fa-sticky-note icon-img text-colors"></i>
            <span>Notes</span>
        </div>
        <div class="desktop-icon" style="top:120px;left:320px;" onclick="os.openApp('calendar')">
            <i class="fa-solid fa-calendar icon-img folder-colors"></i>
            <span>Calendar</span>
        </div>
        <div class="desktop-icon" style="top:120px;left:420px;" onclick="os.openApp('terminal')">
            <i class="fa-solid fa-terminal icon-img text-colors"></i>
            <span>Terminal</span>
        </div>
        <div class="desktop-icon" style="top:120px;left:520px;" onclick="os.openApp('sysinfo')">
            <i class="fa-solid fa-info-circle icon-img web-colors"></i>
            <span>System Info</span>
        </div>
        <div class="desktop-icon" style="top:220px;left:20px;" onclick="os.openApp('taskmanager')">
            <i class="fa-solid fa-list-check icon-img text-colors"></i>
            <span>Task Manager</span>
        </div>
        <div class="desktop-icon" style="top:220px;left:120px;" onclick="os.openApp('weather')">
            <i class="fa-solid fa-cloud-sun icon-img folder-colors"></i>
            <span>Weather</span>
        </div>
        <div class="desktop-icon" style="top:220px;left:220px;" onclick="os.openApp('minesweeper')">
            <i class="fa-solid fa-grid icon-img web-colors"></i>
            <span>Minesweeper</span>
        </div>
        <div class="desktop-icon" style="top:220px;left:320px;" onclick="os.openApp('paint')">
            <i class="fa-solid fa-paintbrush icon-img folder-colors"></i>
            <span>Paint</span>
        </div>
        <div class="desktop-icon" style="top:220px;left:420px;" onclick="os.openApp('mail')">
            <i class="fa-solid fa-envelope icon-img web-colors"></i>
            <span>Mail</span>
        </div>
        <div class="desktop-icon" style="top:320px;left:120px;" onclick="os.openApp('pdfreader')">
            <i class="fa-solid fa-file-pdf icon-img text-colors"></i>
            <span>PDF Reader</span>
        </div>

        <!-- App Dock -->
        <div id="dock-container">
            <div id="dock" class="glass">
                <!-- Icons will be dynamically added here -->
            </div>
        </div>

        <!-- Window Container where apps will be generated -->
        <div id="window-container"></div>
    </div>

    <!-- Taskbar -->
    <div id="taskbar">
        <div id="start-btn" onclick="os.toggleStartMenu()">
            <i class="fa-brands fa-windows"></i>
        </div>
        
        <div id="taskbar-search" class="glass">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search apps..." id="taskbar-search-input" oninput="os.handleSearch(this.value)">
            <div id="search-results-popup" class="glass" style="display:none;"></div>
        </div>
        
        <div id="taskbar-apps">
            <!-- Active apps will appear here -->
        </div>

        <div id="taskbar-widgets" class="glass">
            <div id="widget-weather" title="Click for full weather" onclick="os.openApp('weather')">
                <i class="fa-solid fa-cloud-sun"></i>
                <span class="temp">--°C</span>
            </div>
            <div class="widget-divider"></div>
            <div id="widget-news">
                <div class="news-ticker">
                    <span class="news-headline">Loading latest news...</span>
                </div>
            </div>
        </div>

        <div id="system-tray">
            <div class="tray-icon"><i class="fa-solid fa-wifi"></i></div>
            <div class="tray-icon"><i class="fa-solid fa-volume-high"></i></div>
            <div id="clock">12:00 AM</div>
            <button class="tray-logout" onclick="os.logout()" title="Logout"><i class="fa-solid fa-power-off"></i></button>
        </div>
    </div>

    <!-- Start Menu -->
    <div id="start-menu" class="hidden">
        <div class="start-header">
            <div class="user-info">
                <div class="avatar"><i class="fa-solid fa-user"></i></div>
                <span>Welcome, User</span>
            </div>
            <button class="power-btn" onclick="os.logout()" title="Logout"><i class="fa-solid fa-power-off"></i></button>
        </div>
        <div class="start-apps">
            <!-- Apps will be dynamically populated here -->
        </div>
    </div>

    <!-- App Templates (Hidden) -->
    <template id="tpl-explorer">
        <div class="explorer-app">
            <div class="toolbar">
                <div class="nav-btns" style="display:flex;gap:5px;margin-right:10px;">
                    <button class="btn nav-btn" onclick="os.apps.explorer.goBack()" title="Back"><i class="fa-solid fa-arrow-left"></i></button>
                    <button class="btn nav-btn" onclick="os.apps.explorer.goForward()" title="Forward"><i class="fa-solid fa-arrow-right"></i></button>
                </div>
                <button class="btn" onclick="os.apps.explorer.loadFiles('.')"><i class="fa-solid fa-house"></i> Home</button>
                <button class="btn" onclick="os.apps.explorer.loadFiles(os.apps.explorer.currentPath)"><i class="fa-solid fa-rotate-right"></i> Refresh</button>
                <button class="btn" onclick="os.apps.explorer.openNewFolderDialog()"><i class="fa-solid fa-folder-plus"></i> New Folder</button>
                <button class="btn" onclick="os.apps.explorer.openUploadDialog()"><i class="fa-solid fa-cloud-arrow-up"></i> Upload</button>
                <button class="btn" onclick="os.apps.explorer.deleteFile()" title="Delete"><i class="fa-solid fa-trash"></i></button>
                <div class="breadcrumb-container" id="explorer-breadcrumbs"></div>
            </div>
            <div class="file-list" id="explorer-content" oncontextmenu="os.apps.explorer.showContentMenu(event)">
                <div class="loading">Loading system files...</div>
            </div>
        </div>
    </template>

    <template id="tpl-newfolder">
        <div class="dialog-app">
            <div style="padding:20px;">
                <label style="display:block;margin-bottom:10px;font-size:13px;opacity:0.8;">Enter folder name:</label>
                <input type="text" class="url-input folder-name-input" placeholder="New Folder" style="width:100%;margin-bottom:15px;">
                <div style="display:flex;justify-content:flex-end;gap:10px;">
                    <button class="btn" onclick="os.closeApp('newfolder')">Cancel</button>
                    <button class="btn" style="background:var(--primary);" onclick="os.apps.explorer.createFolderFromDialog(this)">Create</button>
                </div>
            </div>
        </div>
    </template>

    <template id="tpl-upload">
        <div class="dialog-app">
            <div style="padding:20px;text-align:center;">
                <div class="upload-area" style="border:2px dashed rgba(255,255,255,0.2);padding:30px;border-radius:12px;margin-bottom:15px;cursor:pointer;" onclick="this.nextElementSibling.click()">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size:32px;margin-bottom:10px;opacity:0.5;"></i>
                    <div style="font-size:13px;opacity:0.8;">Click or drop files to upload</div>
                </div>
                <input type="file" multiple style="display:none;" onchange="os.apps.explorer.handleUploadSelect(this)">
                <div class="upload-status" style="font-size:12px;opacity:0.6;margin-bottom:10px;text-align:left;">No files selected</div>
                <div class="upload-previews" style="max-height:150px;overflow-y:auto;margin-bottom:15px;text-align:left;"></div>
                <div style="display:flex;justify-content:flex-end;gap:10px;">
                    <button class="btn" onclick="os.closeApp('upload')">Cancel</button>
                    <button class="btn upload-confirm-btn" style="background:var(--primary);display:none;" onclick="os.apps.explorer.confirmUpload(this)">Upload Now</button>
                </div>
            </div>
        </div>
    </template>
    
    <template id="tpl-notepad">
        <div class="notepad-app">
            <div class="toolbar">
                <button class="btn" onclick="os.apps.notepad.save(this)"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                <input type="text" class="filename-input url-input" placeholder="e.g., Doc.txt" style="margin-left:auto; width: 150px; flex:none;">
            </div>
            <textarea class="notepad-textarea" placeholder="Start typing..."></textarea>
        </div>
    </template>

<template id="tpl-browser">
         <div class="browser-app">
            <div class="browser-toolbar">
                <button class="browser-btn" onclick="os.apps.browser.goBack()" title="Back"><i class="fa-solid fa-arrow-left"></i></button>
                <button class="browser-btn" onclick="os.apps.browser.goForward()" title="Forward"><i class="fa-solid fa-arrow-right"></i></button>
                <button class="browser-btn" onclick="os.apps.browser.reload()" title="Refresh"><i class="fa-solid fa-rotate-right"></i></button>
                <button class="browser-btn" onclick="os.apps.browser.goHome()" title="Home"><i class="fa-solid fa-house"></i></button>
                <input type="text" class="browser-url" placeholder="Enter URL or search..." onkeydown="os.apps.browser.handleEnter(event)">
                <button class="browser-btn" onclick="os.apps.browser.navigateFromInput()" title="Go"><i class="fa-solid fa-arrow-right"></i></button>
                <button class="browser-btn" onclick="os.apps.browser.openExternal()" title="Open in new tab"><i class="fa-solid fa-external-link"></i></button>
            </div>
            <div class="browser-content">
                <iframe class="browser-frame" src="about:blank"></iframe>
                <div class="browser-error" style="display:none;padding:40px;text-align:center;color:white;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size:48px;color:#ff5f56;"></i>
                    <h3 style="margin:15px 0;">Website Blocked</h3>
                    <p style="opacity:0.7;">This site cannot be displayed in embedded browser.</p>
                    <button class="btn" style="margin-top:15px;" onclick="os.apps.browser.openExternal()">Open in new tab</button>
                </div>
            </div>
         </div>
     </template>

    <template id="tpl-settings">
        <div class="settings-app" style="padding: 20px; color: white;">
            <h2>Personalize OS</h2>
            <br>
            <label>Upload Wallpaper:</label>
            <div style="margin-top:5px;">
                <input type="file" class="bg-file" accept="image/*" style="margin-bottom:10px;">
            </div>
            <div style="display:flex;gap:10px;margin-bottom:15px;">
                <button class="btn" onclick="os.apps.settings.applyBg(this)" style="background:var(--primary);">Apply Wallpaper</button>
                <button class="btn" onclick="os.apps.settings.resetBg()">Reset</button>
            </div>
            <hr style="border-color:rgba(255,255,255,0.1);margin:15px 0;">
            <label>Or Paste Image URL:</label>
            <div style="display:flex; gap:10px; margin-top:5px;">
                <input type="text" class="url-input bg-input" placeholder="Paste image URL here" style="flex:1;">
                <button class="btn" onclick="os.apps.settings.applyBg(this)">Apply</button>
            </div>
            <br>
            <button class="btn" onclick="os.apps.settings.resetBg()">Reset to Default</button>
        </div>
    </template>

    <template id="tpl-calculator">
        <div class="calculator-app">
            <div class="calc-display">0</div>
            <div class="calc-buttons">
                <button class="calc-btn" onclick="os.apps.calculator.input('C')">C</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('±')">±</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('%')">%</button>
                <button class="calc-btn operator" onclick="os.apps.calculator.input('/')">÷</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('7')">7</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('8')">8</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('9')">9</button>
                <button class="calc-btn operator" onclick="os.apps.calculator.input('*')">×</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('4')">4</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('5')">5</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('6')">6</button>
                <button class="calc-btn operator" onclick="os.apps.calculator.input('-')">−</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('1')">1</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('2')">2</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('3')">3</button>
                <button class="calc-btn operator" onclick="os.apps.calculator.input('+')">+</button>
                <button class="calc-btn zero" onclick="os.apps.calculator.input('0')">0</button>
                <button class="calc-btn" onclick="os.apps.calculator.input('.')">.</button>
                <button class="calc-btn operator" onclick="os.apps.calculator.input('=')">=</button>
            </div>
        </div>
    </template>

    <template id="tpl-clock">
        <div class="clock-app" style="padding:20px;color:white;text-align:center;">
            <div class="clock-display" style="font-size:48px;font-weight:300;">00:00:00</div>
            <div class="clock-date" style="font-size:18px;margin-top:10px;opacity:0.7;">Loading...</div>
            <div style="margin-top:20px;">
                <button class="btn" onclick="os.apps.clock.startAlarm()">Set Alarm</button>
                <input type="time" class="alarm-time" style="margin-left:10px;padding:5px;border-radius:4px;border:none;">
            </div>
            <div class="alarm-list" style="margin-top:20px;text-align:left;"></div>
        </div>
    </template>

    <template id="tpl-imageviewer">
        <div class="imageviewer-app">
            <div class="toolbar">
                <button class="btn" onclick="os.apps.imageviewer.selectFile()"><i class="fa-solid fa-folder-open"></i> Open</button>
                <input type="file" class="iv-file" accept="image/*" style="display:none;" onchange="os.apps.imageviewer.loadFile(this)">
                <input type="text" class="filename-input iv-filename" placeholder="filename.png" style="margin-left:auto;width:120px;flex:none;">
                <button class="btn" onclick="os.apps.imageviewer.save()"><i class="fa-solid fa-floppy-disk"></i> Save</button>
            </div>
            <div class="iv-content">
                <div class="iv-placeholder"><i class="fa-solid fa-image"></i><p>Select an image to view</p></div>
                <img class="iv-image" style="display:none;max-width:100%;max-height:100%;object-fit:contain;">
            </div>
        </div>
    </template>

    <template id="tpl-circleftp">
        <div class="circleftp-app" style="height:100%; width:100%; background:#000;">
            <iframe src="http://new.circleftp.net/" style="width:100%; height:100%; border:none; background:white;"></iframe>
        </div>
    </template>

    <template id="tpl-music">
        <div class="music-app" style="display:flex;flex-direction:column;height:100%;gap:16px;padding:25px;background:linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);border-radius:16px;overflow:hidden;position:relative;">
            <!-- Decorative background glow -->
            <div style="position:absolute;top:-50px;right:-50px;width:150px;height:150px;background:rgba(91,109,248,0.2);filter:blur(60px);border-radius:50%;"></div>
            
            <!-- Header Toolbar -->
            <div class="music-header" style="display:flex;justify-content:space-between;align-items:center;z-index:1;">
                <div style="font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;opacity:0.5;">Music Studio</div>
                <div style="display:flex;gap:10px;">
                    <button class="music-action-btn" onclick="document.querySelector('.music-file').click()"><i class="fa-solid fa-folder-open"></i> Local File</button>
                    <input type="file" class="music-file" accept="audio/*" style="display:none;" multiple onchange="os.apps.music.loadFiles(this)">
                    <button class="music-action-btn" onclick="os.apps.music.showUrlInput()"><i class="fa-solid fa-plus"></i> YouTube</button>
                </div>
            </div>

            <div class="music-url-input glass" style="display:none;gap:8px;padding:12px;border-radius:12px;margin-bottom:5px;border:1px solid rgba(255,255,255,0.1);">
                <input type="text" class="url-input-field" placeholder="Paste YouTube Link here..." style="flex:1;background:transparent;border:none;color:#fff;font-size:12px;outline:none;">
                <button onclick="os.apps.music.addYouTubeFromInput()" style="background:var(--primary);border:none;color:#fff;padding:5px 12px;border-radius:8px;cursor:pointer;font-size:11px;font-weight:600;">Add to Playlist</button>
                <button onclick="os.apps.music.hideUrlInput()" style="background:none;border:none;color:#fff;opacity:0.5;cursor:pointer;"><i class="fa-solid fa-times"></i></button>
            </div>
            
            <!-- Main Content -->
            <div class="music-main" style="display:flex;flex-direction:column;align-items:center;flex:1;justify-content:center;gap:20px;z-index:1;">
                <!-- Vinyl-like Cover Art -->
                <div class="music-vinyl-container" style="position:relative;">
                    <div class="music-cover" id="music-cover" style="width:160px;height:160px;background:rgba(255,255,255,0.05);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 15px 35px rgba(0,0,0,0.5), 0 0 20px rgba(91,109,248,0.3);border:4px solid rgba(255,255,255,0.1);transition:transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
                        <i class="fa-solid fa-compact-disc" style="font-size:80px;color:rgba(255,255,255,0.8);"></i>
                        <div style="position:absolute;width:30px;height:30px;background:#1a1a2e;border-radius:50%;border:2px solid rgba(255,255,255,0.1);"></div>
                    </div>
                </div>
                
                <!-- Track Info -->
                <div class="music-info" style="text-align:center;">
                    <div class="music-title" id="music-title" style="font-size:18px;font-weight:700;color:#fff;margin-bottom:4px;">No Track Selected</div>
                    <div class="music-artist" id="music-artist" style="font-size:12px;opacity:0.5;color:#fff;">Choose music to play</div>
                </div>
                
                <!-- Progress Section -->
                <div style="width:100%;max-width:320px;">
                    <div class="music-progress" id="music-progress" style="width:100%;height:4px;background:rgba(255,255,255,0.1);border-radius:2px;cursor:pointer;position:relative;" onclick="os.apps.music.seek(event)">
                        <div class="music-progress-bar" id="music-progress-bar" style="width:0%;height:100%;background:var(--primary);border-radius:2px;box-shadow:0 0 10px var(--primary);"></div>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:10px;opacity:0.4;margin-top:8px;">
                        <span id="music-current">0:00</span>
                        <span id="music-duration">0:00</span>
                    </div>
                </div>
                
                <!-- Controls -->
                <div class="music-controls" style="display:flex;align-items:center;gap:25px;">
                    <button class="ctrl-btn" onclick="os.apps.music.prev()"><i class="fa-solid fa-backward"></i></button>
                    <button class="play-btn-large" id="music-play-btn" onclick="os.apps.music.play()"><i class="fa-solid fa-play" id="music-play-icon"></i></button>
                    <button class="ctrl-btn" onclick="os.apps.music.next()"><i class="fa-solid fa-forward"></i></button>
                </div>
                
                <!-- Volume -->
                <div style="display:flex;align-items:center;gap:10px;margin-top:5px;">
                    <i class="fa-solid fa-volume-low" style="color:rgba(255,255,255,0.4);font-size:12px;"></i>
                    <input type="range" class="volume-slider" min="0" max="100" value="80" oninput="os.apps.music.setVolume(this.value)" style="width:100px;accent-color:var(--primary);cursor:pointer;height:3px;">
                    <i class="fa-solid fa-volume-high" style="color:rgba(255,255,255,0.4);font-size:12px;"></i>
                </div>
            </div>
            
            <!-- Playlist -->
            <div class="music-playlist-container glass" style="flex:1;max-height:120px;border-radius:15px;padding:10px;overflow:hidden;display:flex;flex-direction:column;">
                <div style="font-size:10px;font-weight:800;opacity:0.4;margin-bottom:8px;padding-left:5px;">PLAYLIST</div>
                <div id="music-playlist" style="flex:1;overflow-y:auto;display:flex;flex-direction:column;gap:5px;">
                    <!-- Items -->
                </div>
            </div>
        </div>
        <style>
            .music-action-btn { background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); color:#fff; padding:6px 12px; border-radius:8px; cursor:pointer; font-size:11px; display:flex; align-items:center; gap:6px; transition:all 0.3s; }
            .music-action-btn:hover { background:rgba(255,255,255,0.1); border-color:var(--primary); color:var(--primary); }
            .btn-circle { width:32px; height:32px; border-radius:50%; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:12px; transition:all 0.3s; }
            .btn-circle:hover { background:var(--primary); border-color:var(--primary); transform:scale(1.1); }
            .ctrl-btn { background:none; border:none; color:#fff; opacity:0.5; font-size:18px; cursor:pointer; transition:all 0.3s; }
            .ctrl-btn:hover { opacity:1; transform:scale(1.2); color:var(--primary); }
            .play-btn-large { width:55px; height:55px; border-radius:50%; background:var(--primary); border:none; color:#fff; font-size:20px; cursor:pointer; box-shadow:0 8px 20px rgba(91,109,248,0.4); transition:all 0.3s; display:flex; align-items:center; justify-content:center; }
            .play-btn-large:hover { transform:scale(1.1); box-shadow:0 10px 25px rgba(91,109,248,0.6); }
            .music-item { padding:8px 12px; border-radius:10px; font-size:12px; cursor:pointer; display:flex; justify-content:space-between; transition:all 0.2s; }
            .music-item:hover { background:rgba(255,255,255,0.05); }
            .music-item.active { background:rgba(91,109,248,0.2); color:var(--primary); }
            .rotating { animation: rotateVinyl 4s linear infinite; }
            @keyframes rotateVinyl { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        </style>
    </template>

    <template id="tpl-notes">
        <div class="notes-app">
            <div class="notes-sidebar">
                <button class="btn" onclick="os.apps.notes.newNote()" style="width:100%;margin-bottom:10px;">+ New Note</button>
                <div class="notes-list"></div>
            </div>
            <div class="notes-editor">
                <input type="text" class="notes-title" placeholder="Note title...">
                <textarea class="notes-content" placeholder="Start writing..."></textarea>
            </div>
        </div>
    </template>

    <template id="tpl-calendar">
        <div class="calendar-app" style="padding:20px;color:white;">
            <div class="cal-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
                <button class="btn" onclick="os.apps.calendar.prev()"><i class="fa-solid fa-chevron-left"></i></button>
                <span class="cal-month" style="font-size:18px;font-weight:500;">Month Year</span>
                <button class="btn" onclick="os.apps.calendar.next()"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
            <div class="cal-grid">
                <div class="cal-daynames" style="display:grid;grid-template-columns:repeat(7,1fr);text-align:center;opacity:0.6;font-size:12px;">
                    <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                </div>
                <div class="cal-days" style="display:grid;grid-template-columns:repeat(7,1fr);gap:5px;text-align:center;"></div>
            </div>
        </div>
    </template>

    <template id="tpl-terminal">
        <div class="terminal-app">
            <div class="terminal-output"></div>
            <div class="terminal-input-line">
                <span class="terminal-prompt">user@webos:~$</span>
                <input type="text" class="terminal-input" onkeydown="os.apps.terminal.handleInput(event)">
            </div>
        </div>
    </template>

    <template id="tpl-sysinfo">
        <div class="sysinfo-app" style="padding:20px;color:white;">
            <h3>System Information</h3>
            <div class="sysinfo-grid" style="margin-top:20px;display:grid;gap:15px;">
                <div class="sysinfo-item"><span style="opacity:0.6;">OS:</span> <span>WebOS 1.0</span></div>
                <div class="sysinfo-item"><span style="opacity:0.6;">Browser:</span> <span class="browser-name"></span></div>
                <div class="sysinfo-item"><span style="opacity:0.6;">Screen:</span> <span class="screen-res"></span></div>
                <div class="sysinfo-item"><span style="opacity:0.6;">User Agent:</span> <span class="user-agent" style="font-size:11px;word-break:break-all;"></span></div>
                <div class="sysinfo-item"><span style="opacity:0.6;">Platform:</span> <span class="platform"></span></div>
                <div class="sysinfo-item"><span style="opacity:0.6;">Language:</span> <span class="language"></span></div>
            </div>
        </div>
    </template>

    <template id="tpl-taskmanager">
        <div class="taskmanager-app" style="padding:20px;color:white;">
            <h3>Running Applications</h3>
            <table class="tm-table" style="width:100%;margin-top:15px;border-collapse:collapse;">
                <thead>
                    <tr style="text-align:left;opacity:0.6;">
                        <th style="padding:8px;border-bottom:1px solid rgba(255,255,255,0.1);">App</th>
                        <th style="padding:8px;border-bottom:1px solid rgba(255,255,255,0.1);">Status</th>
                    </tr>
                </thead>
                <tbody class="tm-list"></tbody>
            </table>
        </div>
    </template>

    <template id="tpl-weather">
        <div class="weather-app" style="padding:20px;color:white;text-align:center;">
            <div class="weather-icon" style="font-size:60px;"><i class="fa-solid fa-cloud"></i></div>
            <div class="weather-temp" style="font-size:48px;font-weight:300;">--°C</div>
            <div class="weather-desc" style="opacity:0.7;">Loading weather...</div>
            <div class="weather-details" style="margin-top:20px;display:flex;justify-content:center;gap:30px;">
                <div><i class="fa-solid fa-droplet"></i> <span class="humidity">--%</span></div>
                <div><i class="fa-solid fa-wind"></i> <span class="wind">--km/h</span></div>
            </div>
            <div style="margin-top:20px;">
                <input type="text" class="weather-city" placeholder="Enter city..." style="padding:8px;border-radius:4px;border:none;width:150px;">
                <button class="btn" onclick="os.apps.weather.search()">Search</button>
            </div>
        </div>
    </template>

    <template id="tpl-minesweeper">
        <div class="minesweeper-app" style="padding:10px;color:white;">
            <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                <span>Mines: <span class="mine-count">10</span></span>
                <button class="btn" onclick="os.apps.minesweeper.init()">Reset</button>
                <span>Time: <span class="time-count">0</span></span>
            </div>
            <div class="ms-grid" style="display:grid;grid-template-columns:repeat(9,30px);gap:2px;"></div>
        </div>
    </template>

    <template id="tpl-paint">
        <div class="paint-app">
            <div class="toolbar">
                <button class="btn" onclick="os.apps.paint.brush()"><i class="fa-solid fa-pen"></i> Brush</button>
                <button class="btn" onclick="os.apps.paint.eraser()"><i class="fa-solid fa-eraser"></i> Eraser</button>
                <button class="btn" onclick="os.apps.paint.clear()"><i class="fa-solid fa-trash"></i> Clear</button>
                <input type="text" class="filename-input paint-filename" placeholder="filename.png" style="margin-left:auto;width:120px;flex:none;">
                <input type="color" class="paint-color" value="#ffffff" style="margin-left:5px;width:30px;height:30px;cursor:pointer;">
                <input type="range" class="paint-size" min="1" max="50" value="5" style="width:80px;margin-left:5px;">
                <button class="btn" onclick="os.apps.paint.openSaveDialog()"><i class="fa-solid fa-floppy-disk"></i> Save</button>
            </div>
            <canvas class="paint-canvas" width="800" height="500"></canvas>
        </div>
    </template>

    <template id="tpl-camera">
        <div class="camera-app">
            <div class="camera-preview">
                <video class="camera-video" autoplay playsinline></video>
                <canvas class="camera-canvas" style="display:none;"></canvas>
            </div>
            <div class="camera-controls">
                <button class="btn" onclick="os.apps.camera.startCamera()"><i class="fa-solid fa-play"></i> Start</button>
                <button class="btn" onclick="os.apps.camera.capture()"><i class="fa-solid fa-camera"></i> Capture</button>
                <button class="btn" onclick="os.apps.camera.savePhoto()"><i class="fa-solid fa-floppy-disk"></i> Save</button>
            </div>
            <div class="camera-preview" style="margin-top:10px;">
                <img class="captured-image" style="max-width:100%;max-height:200px;display:none;border-radius:8px;">
            </div>
        </div>
    </template>

    <template id="tpl-pdfreader">
        <div class="pdfreader-app">
            <div class="toolbar">
                <button class="btn" onclick="document.querySelector('.pdf-file').click()"><i class="fa-solid fa-folder-open"></i> Open</button>
                <input type="file" class="pdf-file" accept=".pdf" style="display:none;" onchange="os.apps.pdfreader.loadFile(this)">
                <button class="btn" onclick="os.apps.pdfreader.prevPage()" title="Previous"><i class="fa-solid fa-chevron-left"></i></button>
                <span class="pdf-page-info">Page 1</span>
                <button class="btn" onclick="os.apps.pdfreader.nextPage()" title="Next"><i class="fa-solid fa-chevron-right"></i></button>
                <span style="flex:1;"></span>
                <button class="btn" onclick="os.apps.pdfreader.zoomOut()"><i class="fa-solid fa-minus"></i></button>
                <button class="btn" onclick="os.apps.pdfreader.zoomIn()"><i class="fa-solid fa-plus"></i></button>
            </div>
            <div class="pdf-content" id="pdf-content-area">
                <div class="pdf-placeholder"><i class="fa-solid fa-file-pdf"></i><p>Select a PDF file to view</p></div>
                <canvas class="pdf-canvas" style="display:none;"></canvas>
            </div>
        </div>
    </template>

    <template id="tpl-savedialog">
        <div class="savedialog-app" style="padding:20px;color:white;">
            <h3 style="margin-bottom:15px;"><i class="fa-solid fa-floppy-disk"></i> Save As</h3>
            <div style="margin-bottom:15px;">
                <label style="display:block;margin-bottom:5px;font-size:13px;opacity:0.7;">File name:</label>
                <input type="text" class="save-filename" style="width:100%;padding:10px;border-radius:6px;border:1px solid rgba(255,255,255,0.2);background:rgba(0,0,0,0.3);color:white;" placeholder="Enter filename">
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;">
                <button class="btn" onclick="os.apps.savedialog.cancel()">Cancel</button>
                <button class="btn" style="background:var(--primary);" onclick="os.apps.savedialog.confirm()">Save</button>
            </div>
        </div>
    </template>

    <template id="tpl-mail">
        <div class="mail-app">
            <div class="mail-sidebar">
                <button class="btn" onclick="os.apps.mail.compose()" style="width:100%;margin-bottom:10px;">+ Compose</button>
                <div class="mail-item active" onclick="os.apps.mail.showInbox()"><i class="fa-solid fa-inbox"></i> Inbox</div>
                <div class="mail-item" onclick="os.apps.mail.showSent()"><i class="fa-solid fa-paper-plane"></i> Sent</div>
            </div>
            <div class="mail-content">
                <div class="mail-view">
                    <div class="mail-list"></div>
                </div>
                <div class="mail-compose" style="display:none;">
                    <input type="text" class="mail-to" placeholder="To: email@example.com" style="width:100%;padding:10px;margin-bottom:10px;border-radius:6px;border:1px solid rgba(255,255,255,0.2);background:rgba(0,0,0,0.3);color:white;">
                    <input type="text" class="mail-subject" placeholder="Subject" style="width:100%;padding:10px;margin-bottom:10px;border-radius:6px;border:1px solid rgba(255,255,255,0.2);background:rgba(0,0,0,0.3);color:white;">
                    <textarea class="mail-body" placeholder="Write your message..." style="width:100%;flex:1;padding:10px;border-radius:6px;border:1px solid rgba(255,255,255,0.2);background:rgba(0,0,0,0.3);color:white;resize:none;"></textarea>
                    <button class="btn" style="margin-top:10px;background:var(--primary);" onclick="os.apps.mail.send()">Send</button>
                </div>
            </div>
        </div>
    </template>

    <template id="tpl-game2048">
        <div class="game2048-app" style="display:flex;flex-direction:column;align-items:center;padding:20px;height:100%;">
            <div style="display:flex;justify-content:space-between;width:100%;margin-bottom:15px;">
                <div class="glass" style="padding:10px 20px;border-radius:10px;text-align:center;">
                    <div style="font-size:12px;opacity:0.7;">SCORE</div>
                    <div class="g2048-score" style="font-size:20px;font-weight:700;">0</div>
                </div>
                <button class="btn btn-lg" onclick="os.apps.game2048.init()" style="padding:10px 20px;border-radius:10px;background:var(--primary);">New Game</button>
            </div>
            <div class="g2048-grid glass" style="width:300px;height:300px;display:grid;grid-template-columns:repeat(4,1fr);grid-template-rows:repeat(4,1fr);gap:10px;padding:10px;border-radius:10px;background:rgba(255,255,255,0.1);">
                <!-- 16 cells -->
            </div>
        </div>
    </template>

    <template id="tpl-appstore">
        <div class="appstore-app" style="padding:20px;height:100%;overflow-y:auto;">
            <div style="display:flex;align-items:center;gap:15px;margin-bottom:25px;">
                <i class="fa-solid fa-shop" style="font-size:32px;color:var(--primary);"></i>
                <div>
                    <h2 style="font-weight:600;">Application Store</h2>
                    <p style="font-size:13px;opacity:0.6;">Manage apps on your desktop</p>
                </div>
            </div>
            <div class="app-list" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));gap:15px;">
                <!-- Apps will be listed here -->
            </div>
        </div>
    </template>

    <template id="tpl-properties">
        <div class="properties-app" style="padding:20px;height:100%;color:white;">
            <div style="display:flex;align-items:center;gap:15px;margin-bottom:20px;">
                <i class="fa-solid fa-file-circle-info" style="font-size:32px;color:var(--primary);"></i>
                <h3 class="prop-name" style="word-break:break-all;">File Name</h3>
            </div>
            <div style="display:grid;grid-template-columns:80px 1fr;gap:10px;font-size:13px;">
                <div style="opacity:0.6;">Type:</div><div class="prop-type">-</div>
                <div style="opacity:0.6;">Size:</div><div class="prop-size">-</div>
                <div style="opacity:0.6;">Location:</div><div class="prop-path" style="word-break:break-all;">-</div>
                <hr style="grid-column: span 2;border-color:rgba(255,255,255,0.1);margin:5px 0;">
                <div style="opacity:0.6;">Created:</div><div class="prop-created">-</div>
                <div style="opacity:0.6;">Modified:</div><div class="prop-modified">-</div>
            </div>
            <div class="prop-share-section" style="margin-top:20px;padding:15px;border-radius:10px;background:rgba(255,255,255,0.05);display:none;">
                <div style="font-weight:600;margin-bottom:10px;">Public Sharing</div>
                <div class="prop-no-share">
                    <p style="font-size:12px;opacity:0.7;margin-bottom:10px;">This file is private. You can share it for 24 hours.</p>
                    <button class="btn" style="width:100%;" onclick="os.apps.properties.share()">Generate Public Link</button>
                </div>
                <div class="prop-is-shared" style="display:none;">
                    <div style="font-size:12px;color:#34d399;margin-bottom:8px;"><i class="fa-solid fa-check-circle"></i> Sharing active</div>
                    <input type="text" class="prop-share-url url-input" readonly style="width:100%;font-size:11px;margin-bottom:8px;">
                    <div style="font-size:11px;opacity:0.6;margin-bottom:10px;">Expires: <span class="prop-share-expiry">-</span></div>
                    <button class="btn" style="width:100%;" onclick="os.apps.properties.unshare()">Stop Sharing</button>
                </div>
            </div>
        </div>
    </template>

    <template id="tpl-cloudshare">
        <div class="cloudshare-app" style="height:100%;display:flex;flex-direction:column;padding:20px;color:white;">
            <div style="text-align:center;margin-bottom:20px;">
                <i class="fa-solid fa-cloud-arrow-up" style="font-size:48px;color:var(--primary);margin-bottom:10px;"></i>
                <h2 style="font-weight:600;">CloudShare</h2>
                <p style="font-size:13px;opacity:0.7;">Upload a file to get an instant 24h public link</p>
            </div>
            
            <div class="cs-dropzone glass" id="cs-dropzone" style="flex:1;border:2px dashed rgba(255,255,255,0.2);border-radius:15px;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;transition:all 0.3s;position:relative;overflow:hidden;" onclick="document.getElementById('cs-file-input').click()">
                <i class="fa-solid fa-arrow-up-from-bracket" style="font-size:32px;opacity:0.3;margin-bottom:15px;"></i>
                <div style="font-weight:500;opacity:0.8;">Drag & Drop or Click</div>
                <div style="font-size:11px;opacity:0.5;margin-top:5px;">Supports any file type</div>
                <input type="file" id="cs-file-input" style="display:none;" onchange="os.apps.cloudshare.handleUpload(this.files[0])">
                <div class="cs-progress" style="position:absolute;bottom:0;left:0;height:4px;background:var(--primary);width:0%;transition:width 0.3s;"></div>
            </div>

            <div class="cs-result" style="margin-top:20px;display:none;">
                <div style="font-size:12px;opacity:0.7;margin-bottom:8px;">Your Public Link:</div>
                <div style="display:flex;gap:10px;">
                    <input type="text" class="cs-url-out url-input" readonly style="flex:1;font-size:12px;">
                    <button class="btn" style="background:var(--primary);" onclick="os.apps.cloudshare.copyLink(this)">Copy</button>
                </div>
        </div>
    </template>

    <template id="tpl-oracle">
        <div class="oracle-app" style="height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px;color:white;text-align:center;">
            <div class="oracle-ball glass-circle" onclick="os.apps.oracle.ask()" style="width:200px;height:200px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;background:radial-gradient(circle at 30% 30%, rgba(255,255,255,0.1), rgba(0,0,0,0.4));box-shadow:0 10px 40px rgba(0,0,0,0.5);">
                <div class="oracle-text" style="font-size:16px;padding:20px;font-weight:600;text-shadow:0 2px 4px rgba(0,0,0,0.5);">Tap for wisdom</div>
            </div>
            <p style="margin-top:25px;opacity:0.6;font-size:13px;">The Oracle sees all...</p>
        </div>
    </template>

    <template id="tpl-speechlab">
        <div class="speechlab-app" style="padding:20px;display:flex;flex-direction:column;height:100%;gap:15px;color:white;">
            <div style="display:flex;align-items:center;gap:15px;margin-bottom:10px;">
                <i class="fa-solid fa-microphone-lines" style="font-size:32px;color:var(--primary);"></i>
                <h3 style="font-weight:600;">SpeechLab Studio</h3>
            </div>
            <textarea class="speech-text glass" style="flex:1;width:100%;padding:15px;border-radius:12px;border:1px solid rgba(255,255,255,0.1);background:rgba(0,0,0,0.2);color:white;resize:none;" placeholder="Type something for the computer to say..."></textarea>
            <div style="display:flex;gap:10px;align-items:center;">
                <select class="speech-voice glass" style="flex:1;padding:10px;border-radius:8px;background:rgba(0,0,0,0.3);color:white;border:1px solid rgba(255,255,255,0.1);"></select>
                <button class="btn btn-lg" style="background:var(--primary);padding:10px 25px;" onclick="os.apps.speechlab.speak(this)"><i class="fa-solid fa-play"></i> Speak</button>
            </div>
        </div>
    </template>

    <template id="tpl-sysguard">
        <div class="sysguard-app" style="padding:20px;color:white;height:100%;overflow-y:auto;">
            <div style="display:flex;align-items:center;gap:15px;margin-bottom:25px;">
                <i class="fa-solid fa-shield-halved" style="font-size:32px;color:#34d399;"></i>
                <h3 style="font-weight:600;">SysGuard Monitor</h3>
            </div>
            
            <div style="display:grid;gap:20px;">
                <div class="glass" style="padding:15px;border-radius:12px;">
                    <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:8px;opacity:0.8;">
                        <span><i class="fa-solid fa-microchip"></i> CPU Usage</span>
                        <span class="cpu-val">0%</span>
                    </div>
                    <div style="height:6px;background:rgba(255,255,255,0.05);border-radius:3px;overflow:hidden;">
                        <div class="cpu-bar" style="height:100%;width:0%;background:linear-gradient(90deg, #34d399, #10b981);transition:width 1s;"></div>
                    </div>
                </div>

                <div class="glass" style="padding:15px;border-radius:12px;">
                    <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:8px;opacity:0.8;">
                        <span><i class="fa-solid fa-memory"></i> Memory</span>
                        <span class="mem-val">0%</span>
                    </div>
                    <div style="height:6px;background:rgba(255,255,255,0.05);border-radius:3px;overflow:hidden;">
                        <div class="mem-bar" style="height:100%;width:0%;background:linear-gradient(90deg, #60a5fa, #3b82f6);transition:width 1s;"></div>
                    </div>
                </div>

                <div class="glass" style="padding:15px;border-radius:12px;">
                    <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:8px;opacity:0.8;">
                        <span><i class="fa-solid fa-hard-drive"></i> Disk Space</span>
                        <span class="disk-val">0%</span>
                    </div>
                    <div style="height:6px;background:rgba(255,255,255,0.05);border-radius:3px;overflow:hidden;">
                        <div class="disk-bar" style="height:100%;width:0%;background:linear-gradient(90deg, #fbbf24, #f59e0b);transition:width 1s;"></div>
                    </div>
                    <div class="disk-details" style="font-size:10px;margin-top:8px;opacity:0.5;">Loading disk info...</div>
                </div>
            </div>
        </div>
    </template>

    <template id="tpl-diskmanager">
        <div class="diskmanager-app" style="padding:25px;height:100%;overflow-y:auto;">
            <div style="margin-bottom:25px;display:flex;align-items:center;gap:15px;">
                <i class="fa-solid fa-microchip" style="font-size:32px;color:var(--primary);"></i>
                <div>
                    <h2 style="margin:0;">Storage Overview</h2>
                    <p style="margin:0;font-size:12px;opacity:0.6;">Manage system partitions and storage health</p>
                </div>
            </div>
            <div class="disk-list">
                <!-- Disks will be loaded here -->
            </div>
            <div style="background:rgba(255,255,255,0.05);padding:15px;border-radius:10px;margin-top:10px;">
                <h4 style="margin-bottom:10px;">System Health</h4>
                <div style="display:flex;gap:20px;">
                    <div><span style="font-size:10px;display:block;opacity:0.6;">Status</span><span style="color:#34d399;">Optimal</span></div>
                    <div><span style="font-size:10px;display:block;opacity:0.6;">Temperature</span><span>38°C</span></div>
                    <div><span style="font-size:10px;display:block;opacity:0.6;">Uptime</span><span>4h 22m</span></div>
                </div>
            </div>
        </div>
    </template>

    <template id="tpl-webstudio">
        <div class="webstudio-app" style="display:flex;height:100%;flex-direction:column;background:#1e1e1e;">
            <div class="studio-toolbar" style="padding:10px;background:#2d2d2d;display:flex;gap:10px;border-bottom:1px solid #444;">
                <button class="btn studio-tab active" data-tab="html" onclick="os.apps.webstudio.switchTab('html')">HTML</button>
                <button class="btn studio-tab" data-tab="css" onclick="os.apps.webstudio.switchTab('css')">CSS</button>
                <button class="btn studio-tab" data-tab="js" onclick="os.apps.webstudio.switchTab('js')">JS</button>
                <div style="flex:1;"></div>
                <button class="btn" style="background:#34d399;" onclick="os.apps.webstudio.render()">Run Code</button>
            </div>
            <div style="display:flex;flex:1;overflow:hidden;">
                <textarea id="studio-editor" style="flex:1;background:#1e1e1e;color:#d4d4d4;border:none;padding:15px;font-family:monospace;font-size:14px;resize:none;outline:none;" oninput="os.apps.webstudio.updateCode(this.value)"><h1>Hello WebOS!</h1>\n<p>Start coding here...</p></textarea>
                <div style="width:5px;background:#333;cursor:col-resize;"></div>
                <iframe id="studio-preview" style="flex:1;background:white;border:none;"></iframe>
            </div>
        </div>
    </template>

    <template id="tpl-dictionary">
        <div class="dictionary-app" style="height:100%;display:flex;flex-direction:column;padding:20px;">
            <div style="display:flex;gap:10px;margin-bottom:20px;">
                <input type="text" id="dict-input" class="url-input" placeholder="Enter word..." style="flex:1;" onkeypress="if(event.key==='Enter') os.apps.dictionary.search()">
                <button class="btn" style="background:var(--primary);" onclick="os.apps.dictionary.search()">Search</button>
            </div>
            <div id="dict-results" class="glass-panel" style="flex:1;overflow-y:auto;background:rgba(255,255,255,0.05);">
                <div style="padding:40px;text-align:center;opacity:0.5;">
                    <i class="fa-solid fa-magnifying-glass" style="font-size:48px;margin-bottom:15px;"></i>
                    <p>Search for any English word</p>
                </div>
            </div>
        </div>
    </template>

    <template id="tpl-thispc">
        <div class="thispc-app" style="padding:20px;display:flex;flex-direction:column;gap:20px;">
            <div style="font-size:14px;font-weight:600;border-bottom:1px solid rgba(255,255,255,0.1);padding-bottom:10px;">Devices and drives (1)</div>
            
            <div class="drive-item" ondblclick="os.apps.thispc.openDrive('C')" style="display:flex;align-items:center;gap:15px;padding:15px;background:rgba(255,255,255,0.05);border-radius:10px;cursor:pointer;width:300px;">
                <div style="font-size:32px;color:var(--primary);"><i class="fa-solid fa-hard-drive"></i></div>
                <div style="flex:1;">
                    <div style="font-weight:600;font-size:14px;">Local Disk (C:)</div>
                    <div class="progress-container" style="height:12px;background:rgba(255,255,255,0.1);border-radius:6px;margin:5px 0;overflow:hidden;">
                        <div class="progress-bar" style="width:45%;height:100%;background:var(--primary);border-radius:6px;"></div>
                    </div>
                    <div style="font-size:11px;opacity:0.6;">124 GB free of 256 GB</div>
                </div>
            </div>
            
            <div style="font-size:14px;font-weight:600;border-bottom:1px solid rgba(255,255,255,0.1);padding-bottom:10px;margin-top:20px;">Folders</div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(100px, 1fr));gap:15px;">
                <div class="pc-folder" ondblclick="os.openApp('explorer'); setTimeout(() => os.apps.explorer.loadFiles('Desktop'), 100)" style="text-align:center;cursor:pointer;">
                    <i class="fa-solid fa-desktop" style="font-size:24px;color:var(--primary);margin-bottom:5px;"></i>
                    <div style="font-size:12px;">Desktop</div>
                </div>
                <div class="pc-folder" ondblclick="os.openApp('explorer'); setTimeout(() => os.apps.explorer.loadFiles('Documents'), 100)" style="text-align:center;cursor:pointer;">
                    <i class="fa-solid fa-file-invoice" style="font-size:24px;color:var(--primary);margin-bottom:5px;"></i>
                    <div style="font-size:12px;">Documents</div>
                </div>
                <div class="pc-folder" ondblclick="os.openApp('explorer'); setTimeout(() => os.apps.explorer.loadFiles('Music'), 100)" style="text-align:center;cursor:pointer;">
                    <i class="fa-solid fa-music" style="font-size:24px;color:var(--primary);margin-bottom:5px;"></i>
                    <div style="font-size:12px;">Music</div>
                </div>
                <div class="pc-folder" ondblclick="os.openApp('explorer'); setTimeout(() => os.apps.explorer.loadFiles('Videos'), 100)" style="text-align:center;cursor:pointer;">
                    <i class="fa-solid fa-video" style="font-size:24px;color:var(--primary);margin-bottom:5px;"></i>
                    <div style="font-size:12px;">Videos</div>
                </div>
            </div>
        </div>
    </template>

    <template id="tpl-videoplayer">
        <div class="videoplayer-app" style="height:100%;background:#000;display:flex;flex-direction:column;">
            <div class="video-toolbar" style="padding:10px;background:rgba(255,255,255,0.05);display:flex;gap:10px;align-items:center;">
                <input type="text" class="video-url-input url-input" placeholder="Paste Video or YouTube URL..." style="flex:1;">
                <button class="btn" style="background:var(--primary);" onclick="os.apps.videoplayer.loadFromInput(this)"><i class="fa-solid fa-play"></i> Play</button>
            </div>
            <div class="video-container" style="flex:1;position:relative;background:#000;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                <video id="video-player-element" controls style="width:100%;height:100%;"></video>
                <iframe id="youtube-player-element" style="width:100%;height:100%;border:none;display:none;" allow="autoplay; encrypted-media" allowfullscreen></iframe>
            </div>
        </div>
    </template>

    <template id="tpl-imageresizer">
        <div class="imageresizer-app" style="padding:20px;display:flex;flex-direction:column;height:100%;overflow-y:auto;">
            <div style="text-align:center;margin-bottom:20px;padding:20px;border:2px dashed rgba(255,255,255,0.1);border-radius:10px;">
                <input type="file" id="ir-upload" accept="image/*" style="display:none;">
                <button class="btn" onclick="document.getElementById('ir-upload').click()"><i class="fa-solid fa-image"></i> Select Image</button>
                <div id="ir-info" style="font-size:12px;opacity:0.6;margin-top:10px;">No image selected</div>
            </div>
            
            <div style="display:flex;gap:20px;margin-bottom:20px;">
                <div style="flex:1;text-align:center;">
                    <span style="font-size:11px;display:block;margin-bottom:5px;">Preview</span>
                    <img id="ir-preview" style="max-width:100%;max-height:150px;border-radius:5px;background:rgba(255,255,255,0.05);">
                </div>
                <div style="flex:1;">
                    <div style="margin-bottom:10px;">
                        <label style="font-size:12px;display:block;">Width (px)</label>
                        <input type="number" id="ir-width" class="url-input" style="width:100%;">
                    </div>
                    <div>
                        <label style="font-size:12px;display:block;">Height (px)</label>
                        <input type="number" id="ir-height" class="url-input" style="width:100%;">
                    </div>
                </div>
            </div>
            
            <button class="btn" style="background:var(--primary);width:100%;margin-bottom:20px;" onclick="os.apps.imageresizer.resize()">Resize Image</button>
            
            <div id="ir-result-container" style="text-align:center;border-top:1px solid rgba(255,255,255,0.1);padding-top:20px;">
                <img id="ir-result" style="max-width:100%;max-height:150px;border-radius:5px;display:none;margin:0 auto 15px;">
                <button id="ir-download" class="btn" style="display:none;background:#34d399;margin:0 auto;"><i class="fa-solid fa-download"></i> Download Resized Image</button>
            </div>
        </div>
    </template>

    <script src="js/os.js?v=<?php echo time(); ?>"></script>
    <script>
        window.onload = function() {
            if(typeof os !== 'undefined') {
                document.getElementById('tab-login').onclick = function() { os.switchTab('login'); };
                document.getElementById('tab-register').onclick = function() { os.switchTab('register'); };
            }
        };
    </script>
</body>
</html>
