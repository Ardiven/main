<?php include "header.php" ?>
<title>Tracking Video</title>
<script src="https://www.youtube.com/iframe_api"></script>

<style>
  .loading-container {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    min-height: 60vh;
  }
  
  .spinner {
    border: 4px solid #f3f4f6;
    border-top: 4px solid #3b82f6;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
  }
  
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
  
  .content-container {
    display: none;
  }
  
  .error-container {
    display: none;
    text-align: center;
    padding: 20px;
  }
</style>

<div class="loading-container" id="loadingContainer">
  <div class="spinner"></div>
  <p class="mt-4 text-gray-600">Memuat data video...</p>
</div>

<div class="content-container" id="contentContainer">
  <h2 class="text-2xl font-bold mb-4">Video Briefing</h2>
  <div class="mb-4">
    <h3 id="videoTitle" class="text-lg font-semibold mb-2"></h3>
    <p id="videoDescription" class="text-gray-600 text-sm"></p>
  </div>
  <!-- Tempat player akan muncul -->
  <div id="player"></div>
</div>

<div class="error-container" id="errorContainer">
  <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
    <strong>Error!</strong> <span id="errorMessage">Gagal memuat data video.</span>
  </div>
  <button onclick="loadVideoData()" class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
    Coba Lagi
  </button>
</div>

<script>
let player;
let startTime = 0;
let realWatchTotal = 0;
let currentVideoData = null;
let youtubeAPIReady = false;
let isPlaying = false;
let lastProgress = 0;
let sessionRealWatch = 0; // Total real watch untuk session ini

// Load YouTube API
function onYouTubeIframeAPIReady() {
  youtubeAPIReady = true;
  // Jika data video sudah siap, langsung buat player
  if (currentVideoData) {
    createPlayer();
  }
}

// Load video data via AJAX
function loadVideoData() {
  // Reset containers
  document.getElementById('loadingContainer').style.display = 'flex';
  document.getElementById('contentContainer').style.display = 'none';
  document.getElementById('errorContainer').style.display = 'none';
  
  // Ambil ID materi dari URL parameter atau bisa dari sumber lain
  const urlParams = new URLSearchParams(window.location.search);
  const materiId = urlParams.get('materi_id') || '1'; // default ID jika tidak ada
  
  fetch('get_video_data.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    },
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      currentVideoData = data;
      
      // Update UI
      document.getElementById('videoTitle').textContent = data.title;
      
      // Hide loading, show content
      document.getElementById('loadingContainer').style.display = 'none';
      document.getElementById('contentContainer').style.display = 'block';
      
      // Create player jika YouTube API sudah ready
      if (youtubeAPIReady) {
        createPlayer();
      }
    } else {
      showError(data.message || 'Gagal memuat data video');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    showError('Terjadi kesalahan saat memuat data');
  });
}

function showError(message) {
  document.getElementById('loadingContainer').style.display = 'none';
  document.getElementById('contentContainer').style.display = 'none';
  document.getElementById('errorContainer').style.display = 'block';
  document.getElementById('errorMessage').textContent = message;
}

function createPlayer() {
  if (player) {
    player.destroy();
  }
  
  player = new YT.Player('player', {
    height: '360',
    width: '640',
    videoId: currentVideoData.youtube_id,
    events: { 
      'onStateChange': onPlayerStateChange,
      'onReady': onPlayerReady
    }
  });
}

function onPlayerReady(event) {
  console.log('Player ready for video:', currentVideoData.title);
  
  // Load progress jika ada
  if (currentVideoData.last_progress) {
    player.seekTo(currentVideoData.last_progress);
  }
}

function onPlayerStateChange(event) {
  if (event.data === YT.PlayerState.PLAYING) {
    startTime = Date.now();
    isPlaying = true;
  }
  
  if (event.data === YT.PlayerState.PAUSED || event.data === YT.PlayerState.ENDED) {
    if (isPlaying) {
      let elapsed = (Date.now() - startTime) / 1000;
      realWatchTotal += elapsed;
      sessionRealWatch += elapsed;
      lastProgress = Math.floor(player.getCurrentTime());
      
      console.log("Durasi real:", realWatchTotal, "detik");
      console.log("Progress:", lastProgress, "detik");

      // Kirim ke server
      sendProgress(
        currentVideoData.materi_id, 
        player.getVideoData().video_id, 
        lastProgress, 
        realWatchTotal
      );
      realWatchTotal = 0;
      isPlaying = false;
    }
  }
}

function sendProgress(materiId, videoId, progress, realWatch) {
  fetch("save_progress.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "materi_id=" + materiId + "&video_id=" + videoId + "&progress=" + progress + "&real_watch=" + realWatch
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Progress saved successfully');
    }
  })
  .catch(error => {
    console.error('Error saving progress:', error);
  });
}

// Fungsi untuk mengirim progress terakhir saat tab ditutup
function sendFinalProgress() {
  if (!player || !currentVideoData) return;
  
  try {
    // Hitung durasi real watch terakhir jika masih playing
    let finalRealWatch = sessionRealWatch;
    if (isPlaying && startTime > 0) {
      let elapsed = (Date.now() - startTime) / 1000;
      finalRealWatch += elapsed;
    }
    
    const finalProgress = Math.floor(player.getCurrentTime());
    
    // Gunakan sendBeacon untuk pengiriman yang lebih reliable saat unload
    const data = new URLSearchParams({
      materi_id: currentVideoData.materi_id,
      video_id: player.getVideoData().video_id,
      progress: finalProgress,
      real_watch: realWatchTotal,
      is_final: 1 // Flag untuk menandai ini adalah pengiriman terakhir
    });
    
    // Coba sendBeacon dulu (lebih reliable untuk unload)
    if (navigator.sendBeacon) {
      navigator.sendBeacon('save_progress.php', data);
      console.log('Final progress sent via sendBeacon');
    } else {
      // Fallback ke fetch dengan keepalive jika sendBeacon tidak didukung
      fetch('save_progress.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: data.toString(),
        keepalive: true
      }).catch(error => {
        console.error('Error sending final progress:', error);
      });
    }
  } catch (error) {
    console.error('Error in sendFinalProgress:', error);
  }
}

// Event listeners untuk mendeteksi tab close/page unload
window.addEventListener('beforeunload', function(event) {
  sendFinalProgress();
});

// Untuk mobile dan beberapa browser modern
window.addEventListener('pagehide', function(event) {
  sendFinalProgress();
});

// Untuk mendeteksi tab visibility change (tidak fokus/minimize)
document.addEventListener('visibilitychange', function() {
  if (document.hidden) {
    // Tab tidak terlihat, hentikan tracking jika sedang playing
    if (isPlaying && player) {
      let elapsed = (Date.now() - startTime) / 1000;
      realWatchTotal += elapsed;
      sessionRealWatch += elapsed;
      lastProgress = Math.floor(player.getCurrentTime());
      
      // Kirim progress saat tab di-hide
      sendProgress(
        currentVideoData.materi_id, 
        player.getVideoData().video_id, 
        lastProgress, 
        realWatchTotal
      );
      realWatchTotal = 0;
      isPlaying = false;
    }
  } else {
    // Tab kembali terlihat, mulai tracking lagi jika video masih playing
    if (player && player.getPlayerState() === YT.PlayerState.PLAYING) {
      startTime = Date.now();
      isPlaying = true;
    }
  }
});

// Start loading when page loads
document.addEventListener('DOMContentLoaded', function() {
  loadVideoData();
});
</script>