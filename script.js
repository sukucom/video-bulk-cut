document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const uploadSection = document.getElementById('upload-section');
    const mappingSection = document.getElementById('mapping-section');
    const progressSection = document.getElementById('progress-section');
    const dropZone = document.getElementById('drop-zone');
    const csvInput = document.getElementById('csv-file');
    const fileInfo = document.getElementById('file-info');
    const fileName = document.getElementById('file-name');
    const removeFileBtn = document.getElementById('remove-file');
    const startBtn = document.getElementById('start-btn');
    const stopBtn = document.getElementById('stop-btn');
    const newBtn = document.getElementById('new-btn');
    const clearLogsBtn = document.getElementById('clear-logs');
    const logsContainer = document.getElementById('logs');
    const mainProgressBar = document.getElementById('main-progress');
    const progressPercent = document.getElementById('progress-percent');
    const progressStatus = document.getElementById('progress-status');
    const totalCountEl = document.getElementById('total-count');
    const processedCountEl = document.getElementById('processed-count');
    const failedCountEl = document.getElementById('failed-count');

    // Mapping Selects
    const mapVideoUrl = document.getElementById('map-video-url');
    const mapStartTime = document.getElementById('map-start-time');
    const mapEndTime = document.getElementById('map-end-time');
    const mapId = document.getElementById('map-id');

    let csvData = [];
    let processingQueue = [];
    let isProcessing = false;
    let processedCount = 0;
    let failedCount = 0;

    // --- File Upload Logic ---

    dropZone.addEventListener('click', () => csvInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--primary)';
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.style.borderColor = 'var(--border)';
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--border)';
        const file = e.dataTransfer.files[0];
        if (file && file.name.endsWith('.csv')) {
            handleFile(file);
        } else {
            addLog('Invalid file type. Please upload a CSV.', 'error');
        }
    });

    csvInput.addEventListener('change', (e) => {
        if (e.target.files[0]) handleFile(e.target.files[0]);
    });

    function handleFile(file) {
        fileName.textContent = file.name;
        fileInfo.classList.remove('hidden');
        dropZone.classList.add('hidden');

        Papa.parse(file, {
            header: true,
            skipEmptyLines: true,
            complete: (results) => {
                csvData = results.data;
                const headers = results.meta.fields;
                populateMappingOptions(headers);
                mappingSection.classList.remove('hidden');
                addLog(`File loaded: ${file.name} (${csvData.length} rows found)`);
            },
            error: (err) => {
                addLog(`Error parsing CSV: ${err.message}`, 'error');
            }
        });
    }

    removeFileBtn.addEventListener('click', () => {
        csvInput.value = '';
        fileInfo.classList.add('hidden');
        dropZone.classList.remove('hidden');
        mappingSection.classList.add('hidden');
        csvData = [];
    });

    function populateMappingOptions(headers) {
        const selects = [mapVideoUrl, mapStartTime, mapEndTime, mapId];
        selects.forEach(select => {
            select.innerHTML = '<option value="">Select Column</option>';
            headers.forEach(header => {
                const option = document.createElement('option');
                option.value = header;
                option.textContent = header;
                select.appendChild(option);
            });

            // Auto-Guess mapping
            if (select.id === 'map-video-url' && headers.includes('media_url')) select.value = 'media_url';
            if (select.id === 'map-start-time' && headers.includes('Tore Start Time')) select.value = 'Tore Start Time';
            if (select.id === 'map-end-time' && headers.includes('Tore End Time')) select.value = 'Tore End Time';
            if (select.id === 'map-id' && headers.includes('Dealer_Code')) select.value = 'Dealer_Code';
        });
    }

    // --- Processing Logic ---

    startBtn.addEventListener('click', () => {
        const urlCol = mapVideoUrl.value;
        const startCol = mapStartTime.value;
        const endCol = mapEndTime.value;
        const idCol = mapId.value;

        if (!urlCol || !startCol || !endCol || !idCol) {
            addLog('Please map all required columns.', 'error');
            return;
        }

        uploadSection.classList.add('hidden');
        mappingSection.classList.add('hidden');
        progressSection.classList.remove('hidden');
        stopBtn.classList.remove('hidden');

        processingQueue = [...csvData];
        totalCountEl.textContent = processingQueue.length;
        processedCount = 0;
        failedCount = 0;
        updateStats();
        
        isProcessing = true;
        processNext();
    });

    async function processNext() {
        if (!isProcessing || processingQueue.length === 0) {
            finishProcessing();
            return;
        }

        const item = processingQueue.shift();
        const url = item[mapVideoUrl.value];
        const start = item[mapStartTime.value];
        const end = item[mapEndTime.value];
        const id = item[mapId.value];

        // Validate values
        if (!url || isNaN(parseFloat(start)) || isNaN(parseFloat(end)) || !id) {
            addLog(`Skipping Row: Invalid data (ID: ${id || 'Unknown'})`, 'error');
            failedCount++;
            updateStats();
            processNext();
            return;
        }

        addLog(`Starting: Video ID ${id}...`);
        progressStatus.textContent = `Processing Video ${id}...`;

        try {
            const response = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ url, start, end, id })
            });

            const result = await response.json();

            if (result.success) {
                addLog(`Success: Video ${id} processed.`, 'success');
                processedCount++;
            } else {
                addLog(`Failed: Video ${id} - ${result.message}`, 'error');
                failedCount++;
            }
        } catch (err) {
            addLog(`Network Error: Video ${id} - ${err.message}`, 'error');
            failedCount++;
        }

        updateStats();
        processNext();
    }

    function updateStats() {
        const total = csvData.length;
        const current = processedCount + failedCount;
        const percent = Math.round((current / total) * 100);
        
        mainProgressBar.style.width = `${percent}%`;
        progressPercent.textContent = `${percent}%`;
        processedCountEl.textContent = processedCount;
        failedCountEl.textContent = failedCount;
    }

    function finishProcessing() {
        isProcessing = false;
        stopBtn.classList.add('hidden');
        newBtn.classList.remove('hidden');
        progressStatus.textContent = "All tasks complete.";
        addLog("Bulk processing finished.");
    }

    stopBtn.addEventListener('click', () => {
        isProcessing = false;
        addLog("Processing stopped by user.", 'error');
        finishProcessing();
    });

    newBtn.addEventListener('click', () => {
        location.reload();
    });

    clearLogsBtn.addEventListener('click', () => {
        logsContainer.innerHTML = '';
    });

    function addLog(message, type = '') {
        const entry = document.createElement('div');
        entry.className = 'log-entry';
        
        const time = new Date().toLocaleTimeString();
        entry.innerHTML = `
            <span class="log-time">${time}</span>
            <span class="log-msg ${type}">${message}</span>
        `;
        
        logsContainer.prepend(entry);
    }
});
