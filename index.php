<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Bulk Cut | Premium Editor</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.3.2/papaparse.min.js"></script>
</head>
<body>
    <div class="background-blur"></div>
    
    <div class="container">
        <header>
            <h1>Video Bulk Cut</h1>
            <p>High-performance automated video segment extraction.</p>
        </header>

        <main>
            <section id="upload-section" class="card">
                <div class="card-header">
                    <span class="step-badge">01</span>
                    <h2>Upload CSV Data</h2>
                </div>
                <div class="upload-zone" id="drop-zone">
                    <input type="file" id="csv-file" accept=".csv" hidden>
                    <div class="upload-content">
                        <div class="upload-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        </div>
                        <p>Drag and drop your CSV file here or <span>browse</span></p>
                        <small>Supported format: .csv</small>
                    </div>
                </div>
                <div id="file-info" class="file-info hidden">
                    <p id="file-name"></p>
                    <button id="remove-file" class="btn-text">Remove</button>
                </div>
            </section>

            <section id="mapping-section" class="card hidden">
                <div class="card-header">
                    <span class="step-badge">02</span>
                    <h2>Column Mapping</h2>
                </div>
                <div class="mapping-grid">
                    <div class="mapping-item">
                        <label for="map-video-url">Video Media URL</label>
                        <select id="map-video-url" class="form-select"><option value="">Select Column</option></select>
                    </div>
                    <div class="mapping-item">
                        <label for="map-start-time">Start Time (sec)</label>
                        <select id="map-start-time" class="form-select"><option value="">Select Column</option></select>
                    </div>
                    <div class="mapping-item">
                        <label for="map-end-time">End Time (sec)</label>
                        <select id="map-end-time" class="form-select"><option value="">Select Column</option></select>
                    </div>
                    <div class="mapping-item">
                        <label for="map-id">Unique ID / Name</label>
                        <select id="map-id" class="form-select"><option value="">Select Column</option></select>
                    </div>
                </div>
                <div class="card-actions">
                    <button id="start-btn" class="btn-primary">Start Processing</button>
                </div>
            </section>

            <section id="progress-section" class="card hidden">
                <div class="card-header">
                    <span class="step-badge">03</span>
                    <h2>Processing Dashboard</h2>
                </div>
                <div class="stats-overview">
                    <div class="stat-box">
                        <span class="stat-label">Total</span>
                        <span id="total-count" class="stat-value">0</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-label">Processed</span>
                        <span id="processed-count" class="stat-value text-success">0</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-label">Failed</span>
                        <span id="failed-count" class="stat-value text-danger">0</span>
                    </div>
                </div>
                <div class="progress-container">
                    <div class="progress-bar-wrapper">
                        <div id="main-progress" class="progress-bar"></div>
                    </div>
                    <div class="progress-labels">
                        <span id="progress-percent">0%</span>
                        <span id="progress-status">Ready to process...</span>
                    </div>
                </div>
                <div class="log-container">
                    <div class="log-header">
                        <h3>Activity Log</h3>
                        <button id="clear-logs" class="btn-text">Clear</button>
                    </div>
                    <div id="logs" class="log-content"></div>
                </div>
                <div class="card-actions">
                    <button id="stop-btn" class="btn-danger hidden">Stop Process</button>
                    <button id="new-btn" class="btn-secondary hidden">New Project</button>
                </div>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 Video Bulk Cut Tool. All Rights Reserved.</p>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>
