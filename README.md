# Video Bulk Cut Tool

A high-performance, web-based automation tool for bulk video segment extraction. Precise cutting and merging driven by simple CSV data.

![License](https://img.shields.libs/github/license/username/repository)
![PHP](https://img.shields.libs/badge/PHP-8.x-777bb4.svg)
![FFmpeg](https://img.shields.libs/badge/FFmpeg-Included-007808.svg)

## 🚀 Key Features

- **Premium Web UI**: Clean, modern interface with glassmorphism effects and dark mode.
- **Dynamic Field Mapping**: Map your own CSV columns to Video URL, Start Time, End Time, and Output ID.
- **Sequenced Processing**: Uses AJAX-based row-by-row processing to prevent server timeouts, even for massive datasets.
- **Real-time Progress Dashboard**: Track completion status, success rates, and live activity logs.
- **Smart FFmpeg Logic**: Extracts and merges segments with sub-second precision (removes a specified segment and joins the rest).

## 🛠 Prerequisites

Ensure your server environment has:
- **PHP 7.4 or higher**
- **FFmpeg** installed and accessible via system path
- **cURL** extension enabled
- Write permissions for `temp/` and `output/` directories

## 📦 Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/yourusername/video-bulk-cut.git
   cd video-bulk-cut
   ```

2. **Set permissions**:
   ```bash
   mkdir temp output
   chmod 777 temp output
   ```

3. **Run locally** (optional for dev):
   ```bash
   php -S localhost:8000
   ```

## 📖 Usage Guide

1. **Upload**: Drag your CSV file into the dashboard.
2. **Map**: Select the headers from your CSV that correspond to:
   - **Video URL**: Where to download the source file.
   - **Start/End Time**: The segment to be *removed* from the video.
   - **Unique ID**: The name for the final processed file.
3. **Process**: Click "Start Processing". The tool handles downloads, cuts, and cleanup automatically.
4. **Export**: Grab your processed videos from the `output/` folder.

## ⚙️ Technical Architecture

- **Frontend**: Vanilla CSS with HSL-based design system, PapaParse for CSV handling, and custom AJAX queue logic.
- **Backend**: PHP `exec()` bridge to `ffmpeg` and `curl`.
- **Cleanup**: Temporary downloads are automatically deleted after processing to save disk space.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📜 License

Distributed under the MIT License. See `LICENSE` for more information.
