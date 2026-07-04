<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Component Library</title>
    <link rel="stylesheet" href="{{ asset('resources/css/component-showcase.css') }}">
</head>
<body>
    <div class="container">
        <!-- HERO SECTION -->
        <div class="hero">
            <h1>Admin Dashboard UI Theme</h1>
            <p>A comprehensive, clean, and professional design system for modern web applications. Built with focus on user experience, accessibility, and visual consistency.</p>
        </div>

        <!-- COLOR PALETTE -->
        <div class="section">
            <h2 class="section-title">Color Palette</h2>
            <p class="section-subtitle">Core colors used throughout the design system</p>
            
            <div class="color-grid">
                <div class="color-item">
                    <div class="color-swatch" style="background: #0D0D0D; border: 2px dashed var(--border-light);">Bg Primary</div>
                    <div class="color-label">Primary Background</div>
                    <div class="color-code">#0D0D0D</div>
                </div>
                <div class="color-item">
                    <div class="color-swatch" style="background: #1A1A1A;">Bg Secondary</div>
                    <div class="color-label">Secondary Background</div>
                    <div class="color-code">#1A1A1A</div>
                </div>
                <div class="color-item">
                    <div class="color-swatch" style="background: #222222;">Bg Tertiary</div>
                    <div class="color-label">Tertiary Background</div>
                    <div class="color-code">#222222</div>
                </div>
                <div class="color-item">
                    <div class="color-swatch" style="background: #E53935;">Accent Red</div>
                    <div class="color-label">Primary Accent</div>
                    <div class="color-code">#E53935</div>
                </div>
                <div class="color-item">
                    <div class="color-swatch" style="background: #FFFFFF;">Text Primary</div>
                    <div class="color-label">Primary Text</div>
                    <div class="color-code">#FFFFFF</div>
                </div>
                <div class="color-item">
                    <div class="color-swatch" style="background: #B0B0B0;">Text Secondary</div>
                    <div class="color-label">Secondary Text</div>
                    <div class="color-code">#B0B0B0</div>
                </div>
            </div>
        </div>

        <!-- BUTTONS -->
        <div class="section">
            <h2 class="section-title">Buttons</h2>
            <p class="section-subtitle">Interactive button components in various states</p>
            
            <div class="component-grid">
                <div class="component-box">
                    <div class="component-label">Primary Button</div>
                    <div class="btn-row">
                        <button class="btn btn-primary">Button</button>
                        <button class="btn btn-primary" disabled>Disabled</button>
                    </div>
                </div>

                <div class="component-box">
                    <div class="component-label">Secondary Button</div>
                    <div class="btn-row">
                        <button class="btn btn-secondary">Button</button>
                        <button class="btn btn-secondary" disabled>Disabled</button>
                    </div>
                </div>

                <div class="component-box">
                    <div class="component-label">Ghost Button</div>
                    <div class="btn-row">
                        <button class="btn btn-ghost">Button</button>
                        <button class="btn btn-ghost" disabled>Disabled</button>
                    </div>
                </div>

                <div class="component-box">
                    <div class="component-label">With Icons</div>
                    <div class="btn-row">
                        <button class="btn btn-primary"><span>✨</span> Create</button>
                        <button class="btn btn-secondary"><span>📝</span> Edit</button>
                        <button class="btn btn-ghost"><span>🗑️</span> Delete</button>
                    </div>
                </div>

                <div class="component-box">
                    <div class="component-label">Button Sizes</div>
                    <div class="btn-row" style="gap: 4px; flex-direction: column;">
                        <button class="btn btn-primary" style="padding: 8px 12px; font-size: 12px;">Small</button>
                        <button class="btn btn-primary">Medium</button>
                        <button class="btn btn-primary" style="padding: 14px 24px; font-size: 14px;">Large</button>
                    </div>
                </div>

                <div class="component-box">
                    <div class="component-label">Full Width</div>
                    <button class="btn btn-primary" style="width: 100%; justify-content: center;">Full Width Button</button>
                </div>
            </div>
        </div>

        <!-- BADGES & STATUS -->
        <div class="section">
            <h2 class="section-title">Badges & Status Indicators</h2>
            <p class="section-subtitle">Status and label components</p>
            
            <div class="component-grid">
                <div class="component-box">
                    <div class="component-label">Status Badges</div>
                    <div class="badge-row">
                        <span class="badge badge-success">✓ Success</span>
                        <span class="badge badge-warning">⏱ Pending</span>
                        <span class="badge badge-error">✕ Error</span>
                        <span class="badge badge-info">ℹ Info</span>
                    </div>
                </div>

                <div class="component-box">
                    <div class="component-label">Outlined Badges</div>
                    <div class="badge-row">
                        <div class="badge" style="background: rgba(76, 175, 80, 0.2); border: 1px solid var(--status-success); color: var(--status-success);">Active</div>
                        <div class="badge" style="background: rgba(239, 83, 80, 0.2); border: 1px solid var(--status-error); color: var(--status-error);">Inactive</div>
                        <div class="badge" style="background: rgba(41, 182, 246, 0.2); border: 1px solid var(--status-info); color: var(--status-info);">New</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FORM ELEMENTS -->
        <div class="section">
            <h2 class="section-title">Form Elements</h2>
            <p class="section-subtitle">Input fields, selects, and textareas</p>
            
            <div class="component-grid">
                <div class="component-box">
                    <div class="input-group">
                        <label>Text Input</label>
                        <input type="text" placeholder="Enter text...">
                    </div>
                </div>

                <div class="component-box">
                    <div class="input-group">
                        <label>Email Input</label>
                        <input type="email" placeholder="user@example.com">
                    </div>
                </div>

                <div class="component-box">
                    <div class="input-group">
                        <label>Number Input</label>
                        <input type="number" placeholder="0" value="42">
                    </div>
                </div>

                <div class="component-box">
                    <div class="input-group">
                        <label>Select Dropdown</label>
                        <select>
                            <option>Select an option</option>
                            <option>Option 1</option>
                            <option>Option 2</option>
                            <option>Option 3</option>
                        </select>
                    </div>
                </div>

                <div class="component-box">
                    <div class="input-group">
                        <label>Textarea</label>
                        <textarea placeholder="Enter your message..." rows="4"></textarea>
                    </div>
                </div>

                <div class="component-box">
                    <div class="input-group">
                        <label>Focused Input</label>
                        <input type="text" placeholder="Click to focus" autofocus>
                    </div>
                </div>
            </div>
        </div>

        <!-- ALERTS -->
        <div class="section">
            <h2 class="section-title">Alerts & Notifications</h2>
            <p class="section-subtitle">Alert messages for different states</p>
            
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div class="alert alert-success">
                    <span>✓</span>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 2px;">Success!</div>
                        <div>Your action has been completed successfully.</div>
                    </div>
                </div>

                <div class="alert alert-warning">
                    <span>⚠️</span>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 2px;">Warning</div>
                        <div>Please review your input before proceeding.</div>
                    </div>
                </div>

                <div class="alert alert-error">
                    <span>✕</span>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 2px;">Error</div>
                        <div>Something went wrong. Please try again later.</div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <span>ℹ</span>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 2px;">Information</div>
                        <div>This is an informational message for users.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ICONS -->
        <div class="section">
            <h2 class="section-title">Icon Set</h2>
            <p class="section-subtitle">Sample icons used throughout the interface</p>
            
            <div class="icon-grid">
                <div class="icon-item">
                    <span>📊</span>
                    <div class="icon-label">Dashboard</div>
                </div>
                <div class="icon-item">
                    <span>👥</span>
                    <div class="icon-label">Users</div>
                </div>
                <div class="icon-item">
                    <span>💳</span>
                    <div class="icon-label">Payments</div>
                </div>
                <div class="icon-item">
                    <span>📦</span>
                    <div class="icon-label">Products</div>
                </div>
                <div class="icon-item">
                    <span>📋</span>
                    <div class="icon-label">Orders</div>
                </div>
                <div class="icon-item">
                    <span>⚙️</span>
                    <div class="icon-label">Settings</div>
                </div>
                <div class="icon-item">
                    <span>🔔</span>
                    <div class="icon-label">Notifications</div>
                </div>
                <div class="icon-item">
                    <span>🔍</span>
                    <div class="icon-label">Search</div>
                </div>
                <div class="icon-item">
                    <span>✨</span>
                    <div class="icon-label">Create</div>
                </div>
                <div class="icon-item">
                    <span>📝</span>
                    <div class="icon-label">Edit</div>
                </div>
                <div class="icon-item">
                    <span>🗑️</span>
                    <div class="icon-label">Delete</div>
                </div>
                <div class="icon-item">
                    <span>✓</span>
                    <div class="icon-label">Confirm</div>
                </div>
            </div>
        </div>

        <!-- DESIGN TOKENS -->
        <div class="section">
            <h2 class="section-title">Design Tokens & CSS Variables</h2>
            <p class="section-subtitle">Core design system variables</p>
            
            <div class="code-block">
:root {
  /* Colors */
  --bg-primary: #0D0D0D;
  --bg-secondary: #1A1A1A;
  --bg-tertiary: #222222;
  --accent-red: #E53935;
  --accent-red-hover: #FF5252;
  --text-primary: #FFFFFF;
  --text-secondary: #B0B0B0;
  --text-tertiary: #808080;
  --border-light: #2A2A2A;
  
  /* Status Colors */
  --status-success: #4CAF50;
  --status-warning: #FFA726;
  --status-error: #EF5350;
  --status-info: #29B6F6;
  
  /* Shadows */
  --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
  --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.4);
  --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.5);
  
  /* Transitions */
  --transition-fast: 150ms ease-in-out;
  --transition-base: 250ms ease-in-out;
}
            </div>
        </div>

        <!-- GUIDELINES -->
        <div class="section">
            <h2 class="section-title">Design Guidelines</h2>
            <p class="section-subtitle">Best practices for using this design system</p>
            
            <div class="component-grid">
                <div class="component-box">
                    <div style="font-weight: 600; margin-bottom: 8px; color: var(--accent-red);">✨ Consistency</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Use consistent spacing, typography, and colors throughout the interface. Always refer to the design tokens.</div>
                </div>

                <div class="component-box">
                    <div style="font-weight: 600; margin-bottom: 8px; color: var(--accent-red);">⚡ Performance</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Use CSS variables and minimize DOM elements. Optimize images and keep animations smooth at 60fps.</div>
                </div>

                <div class="component-box">
                    <div style="font-weight: 600; margin-bottom: 8px; color: var(--accent-red);">♿ Accessibility</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Maintain contrast ratios, use semantic HTML, provide keyboard navigation, and test with screen readers.</div>
                </div>

                <div class="component-box">
                    <div style="font-weight: 600; margin-bottom: 8px; color: var(--accent-red);">📱 Responsive</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Design mobile-first. Use flexible layouts and ensure all components work on different screen sizes.</div>
                </div>

                <div class="component-box">
                    <div style="font-weight: 600; margin-bottom: 8px; color: var(--accent-red);">🎯 User Focus</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Prioritize user experience. Test with real users and iterate based on feedback and analytics.</div>
                </div>

                <div class="component-box">
                    <div style="font-weight: 600; margin-bottom: 8px; color: var(--accent-red);">🔄 Feedback</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Provide clear visual feedback for all interactions. Use hover states, loading indicators, and success messages.</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
