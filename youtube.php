<?php include "header.php" ?>
<title>Video Briefing LEG</title>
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
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
  }
  
  .error-container {
    display: none;
    text-align: center;
    padding: 20px;
    max-width: 600px;
    margin: 0 auto;
  }
  
  .video-header {
    text-align: center;
    margin-bottom: 30px;
    margin-top: 30px;
  }
  
  .video-title {
    font-size: 2.5rem;
    font-weight: bold;
    color: #f59e0b;
    margin-bottom: 25px;
  }
  
  .video-player-container {
    position: relative;
    width: 100%;
    max-width: 100%;
    margin: 0 auto 45px auto;
    background: #000;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    /* Aspect ratio 16:9 untuk responsive */
    aspect-ratio: 16 / 9;
  }
  
  #player {
    width: 100% !important;
    height: 100% !important;
  }
  
  .playlist-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: #f59e0b;
    color: white;
    text-decoration: none;
    padding: 12px 24px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    max-width: 300px;
    margin: 0 auto;
  }
  
  .playlist-link:hover {
    background: #d97706;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
  }
  
  .playlist-icon {
    width: 20px;
    height: 20px;
  }
  
  @media (max-width: 768px) {
    .video-title {
      font-size: 2rem;
    }
    
    .content-container {
      padding: 15px;
    }
  }
</style>

<div class="loading-container" id="loadingContainer">
  <div class="spinner"></div>
  <p class="mt-4 text-gray-600">Memuat data video...</p>
</div>

<div class="content-container" id="contentContainer">
  <div class="video-header">
    <h1 class="video-title" id="mainTitle">Video Briefing LEG</h1>
    <div class="">
      <h3 id="videoTitle" class="text-lg font-semibold mb-2 text-gray-800"></h3>
      <p id="videoDescription" class="text-gray-600 text-sm"></p>
    </div>
  </div>
  
  <div class="video-player-container">
    <!-- Tempat player akan muncul -->
    <div id="player"></div>
  </div>
  
  <div class="text-center">
    <a href="https://youtube.com/playlist?list=PLBsqriTr7ixSrtel7ENUqDko8jAcZcoEa&feature=shared" 
       class="playlist-link" 
       target="_blank">
      <svg class="playlist-icon" fill="currentColor" viewBox="0 0 24 24">
        <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-8 12.5v-9l6 4.5-6 4.5z"/>
      </svg>
      Full Playlist of Briefing LEG
    </a>
  </div>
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
let sessionRealWatch = 0;

// Load YouTube API
function onYouTubeIframeAPIReady() {
  youtubeAPIReady = true;
  if (currentVideoData) {
    createPlayer();
  }
}

// Load video data via AJAX
function loadVideoData() {
  document.getElementById('loadingContainer').style.display = 'flex';
  document.getElementById('contentContainer').style.display = 'none';
  document.getElementById('errorContainer').style.display = 'none';
  
  fetch('get_video_data.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    }
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      currentVideoData = data;
      
      // Update UI dengan data yang diterima
      document.getElementById('mainTitle').textContent = 'Video Briefing '+data.title;
      
      document.getElementById('loadingContainer').style.display = 'none';
      document.getElementById('contentContainer').style.display = 'block';
      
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
    width: '100%',
    height: '100%',
    videoId: currentVideoData.youtube_id,
    playerVars: {
      'autoplay': 0,
      'controls': 1,
      'rel': 0,
      'showinfo': 0,
      'modestbranding': 1,
      'fs': 1,  // Enable fullscreen button
      'cc_load_policy': 1,  // Show closed captions
      'iv_load_policy': 3,  // Hide video annotations
      'playsinline': 1  // For mobile devices
    },
    events: { 
      'onStateChange': onPlayerStateChange,
      'onReady': onPlayerReady
    }
  });
}

function onPlayerReady(event) {
  console.log('Player ready:', currentVideoData.title);
  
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
    body: `materi_id=${materiId}&video_id=${videoId}&progress=${progress}&real_watch=${realWatch}`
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

function sendFinalProgress() {
  if (!player || !currentVideoData) return;
  
  try {
    let finalRealWatch = sessionRealWatch;
    if (isPlaying && startTime > 0) {
      let elapsed = (Date.now() - startTime) / 1000;
      finalRealWatch += elapsed;
    }
    
    const finalProgress = Math.floor(player.getCurrentTime());
    
    const data = new URLSearchParams({
      materi_id: currentVideoData.materi_id,
      video_id: player.getVideoData().video_id,
      progress: finalProgress,
      real_watch: realWatchTotal,
      is_final: 1
    });
    
    if (navigator.sendBeacon) {
      navigator.sendBeacon('save_progress.php', data);
      console.log('Final progress sent via sendBeacon');
    } else {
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

// Event listeners
window.addEventListener('beforeunload', function(event) {
  sendFinalProgress();
});

window.addEventListener('pagehide', function(event) {
  sendFinalProgress();
});

document.addEventListener('visibilitychange', function() {
  if (document.hidden) {
    if (isPlaying && player) {
      let elapsed = (Date.now() - startTime) / 1000;
      realWatchTotal += elapsed;
      sessionRealWatch += elapsed;
      lastProgress = Math.floor(player.getCurrentTime());
      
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