// AI Playlist Maker functionality
let currentPlaylist = [];
let isGenerating = false;

// Helper functions for status display
function getStatusClass(status) {
  switch (status) {
    case 'monetizable': return 'monetizable'
    case 'limited': return 'limited'
    case 'blocked': return 'blocked'
    default: return 'unknown'
  }
}

function getStatusText(status) {
  switch (status) {
    case 'monetizable': return 'Monetizable'
    case 'limited': return 'Limited'
    case 'blocked': return 'Blocked'
    default: return 'Unknown'
  }
}

// Sample East African tracks database
const eastAfricanTracks = [
  // Bongo Flava
  { title: "Waah!", artist: "Diamond Platnumz", genre: "Bongo", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 128, key: "Am", status: "monetizable", releaseDate: "Dec 15, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: true, extended: true } },
  { title: "Yope Remix", artist: "Harmonize ft. Naira Marley", genre: "Bongo", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 112, key: "Gm", status: "limited", releaseDate: "Nov 28, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: false, instrumental: true, extended: true } },
  { title: "Uno", artist: "Rayvanny", genre: "Bongo", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 140, key: "Dm", status: "monetizable", releaseDate: "Dec 10, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: false, extended: true } },
  { title: "Naanzaje", artist: "Jay Melody", genre: "Bongo", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 124, key: "Fm", status: "monetizable", releaseDate: "Dec 5, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: true, extended: false } },
  { title: "Bado", artist: "Zuchu", genre: "Bongo", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 108, key: "Cm", status: "limited", releaseDate: "Nov 20, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: false, instrumental: true, extended: true } },

  // Afrobeat
  { title: "Last Last", artist: "Burna Boy", genre: "Afrobeat", cover: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=48&h=48&fit=crop", bpm: 132, key: "Em", status: "monetizable", releaseDate: "Oct 15, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: true, extended: true } },
  { title: "Essence", artist: "Wizkid ft. Tems", genre: "Afrobeat", cover: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=48&h=48&fit=crop", bpm: 116, key: "Bb", status: "monetizable", releaseDate: "Sep 22, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: false, extended: true } },
  { title: "FEM", artist: "Davido", genre: "Afrobeat", cover: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=48&h=48&fit=crop", bpm: 120, key: "F#m", status: "limited", releaseDate: "Nov 8, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: false, instrumental: true, extended: true } },
  { title: "Calm Down", artist: "Rema", genre: "Afrobeat", cover: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=48&h=48&fit=crop", bpm: 108, key: "C", status: "monetizable", releaseDate: "Dec 1, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: true, extended: false } },
  { title: "Peru", artist: "Fireboy DML", genre: "Afrobeat", cover: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=48&h=48&fit=crop", bpm: 104, key: "Am", status: "monetizable", releaseDate: "Oct 30, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: true, extended: true } },

  // Kenyan Music
  { title: "Lamba Lolo", artist: "Ethic Entertainment", genre: "Gengetone", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 136, key: "Gm", status: "monetizable", releaseDate: "Nov 12, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: true, extended: true } },
  { title: "Wamlambez", artist: "Sailors", genre: "Gengetone", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 144, key: "Dm", status: "limited", releaseDate: "Oct 25, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: false, instrumental: true, extended: false } },
  { title: "Tuko Pamoja", artist: "Boondocks Gang", genre: "Gengetone", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 128, key: "Am", status: "monetizable", releaseDate: "Dec 3, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: false, extended: true } },
  { title: "Jeraha", artist: "Otile Brown", genre: "Kenyan R&B", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 92, key: "Fm", status: "monetizable", releaseDate: "Nov 18, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: true, instrumental: true, extended: true } },
  { title: "Cheza Kama Wewe", artist: "Tanasha Donna", genre: "Kenyan Pop", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop", bpm: 100, key: "C", status: "limited", releaseDate: "Oct 10, 2024", youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", downloads: { acapella: false, instrumental: true, extended: true } },
  
  // More tracks for variety
  { title: "Jeje", artist: "Diamond Platnumz", genre: "Bongo", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop" },
  { title: "Kwangwaru", artist: "Harmonize", genre: "Bongo", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop" },
  { title: "Sponyo", artist: "Wizkid", genre: "Afrobeat", cover: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=48&h=48&fit=crop" },
  { title: "Ginger", artist: "Wizkid ft. Burna Boy", genre: "Afrobeat", cover: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=48&h=48&fit=crop" },
  { title: "Pandana", artist: "Ethic Entertainment", genre: "Gengetone", cover: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop" }
];

// AI responses for different types of requests
const aiResponses = {
  bongo: "Great choice! I'm creating a Bongo Flava playlist with the hottest tracks from Tanzania. Expect hits from Diamond Platnumz, Harmonize, Jay Melody, and more!",
  afrobeat: "Perfect! I'm curating an Afrobeat playlist featuring the biggest stars from Nigeria and West Africa. Get ready for Burna Boy, Wizkid, Davido vibes!",
  kenyan: "Awesome! I'm putting together a Kenyan playlist with the freshest Gengetone and local hits. Ethic, Sailors, and Boondocks Gang coming right up!",
  workout: "Let's get you pumped! I'm creating a high-energy workout playlist with the most energetic East African bangers to keep you motivated!",
  party: "Party time! I'm mixing the hottest party anthems from across East Africa. This playlist will definitely get the crowd moving!",
  love: "Romance mode activated! I'm selecting the most beautiful love songs from East African artists. Perfect for those special moments!",
  default: "I'm analyzing your request and creating a personalized playlist just for you. This is going to be amazing!"
};

// Generate playlist based on user input
function generatePlaylist(prompt) {
  if (isGenerating) return;
  
  isGenerating = true;
  
  // Add user message to chat
  addMessage(prompt, 'user');
  
  // Determine playlist type and AI response
  const lowerPrompt = prompt.toLowerCase();
  let responseType = 'default';
  let playlistTitle = 'Your AI Generated Playlist';
  
  if (lowerPrompt.includes('bongo') || lowerPrompt.includes('tanzania')) {
    responseType = 'bongo';
    playlistTitle = 'Bongo Flava Mix 2025';
  } else if (lowerPrompt.includes('afrobeat') || lowerPrompt.includes('nigeria')) {
    responseType = 'afrobeat';
    playlistTitle = 'Afrobeat Vibes';
  } else if (lowerPrompt.includes('kenyan') || lowerPrompt.includes('gengetone')) {
    responseType = 'kenyan';
    playlistTitle = 'Kenyan Hits Playlist';
  } else if (lowerPrompt.includes('workout') || lowerPrompt.includes('gym')) {
    responseType = 'workout';
    playlistTitle = 'East African Workout Mix';
  } else if (lowerPrompt.includes('party') || lowerPrompt.includes('dance')) {
    responseType = 'party';
    playlistTitle = 'East African Party Mix';
  } else if (lowerPrompt.includes('love') || lowerPrompt.includes('romantic')) {
    responseType = 'love';
    playlistTitle = 'East African Love Songs';
  }
  
  // Show AI typing indicator
  showTypingIndicator();
  
  setTimeout(() => {
    hideTypingIndicator();
    
    // Add AI response
    addMessage(aiResponses[responseType], 'ai');
    
    // Generate tracks based on request
    const tracks = generateTracksForRequest(lowerPrompt, responseType);
    currentPlaylist = tracks;
    
    // Show playlist
    displayPlaylist(playlistTitle, tracks);
    
    isGenerating = false;
  }, 2000);
}

// Generate tracks based on request type
function generateTracksForRequest(prompt, type) {
  let filteredTracks = [...eastAfricanTracks];
  
  // Filter based on type
  if (type === 'bongo') {
    filteredTracks = eastAfricanTracks.filter(track => track.genre === 'Bongo');
  } else if (type === 'afrobeat') {
    filteredTracks = eastAfricanTracks.filter(track => track.genre === 'Afrobeat');
  } else if (type === 'kenyan') {
    filteredTracks = eastAfricanTracks.filter(track => track.genre.includes('Gengetone') || track.genre.includes('Kenyan'));
  }
  
  // Shuffle and select 8-12 tracks
  const shuffled = filteredTracks.sort(() => 0.5 - Math.random());
  const count = Math.floor(Math.random() * 5) + 8; // 8-12 tracks
  
  return shuffled.slice(0, count);
}

// Add message to chat
function addMessage(text, sender) {
  const chatMessages = document.getElementById('chatMessages');
  const messageDiv = document.createElement('div');
  messageDiv.className = `message ${sender}-message`;
  
  const avatarIcon = sender === 'ai' ? 'fas fa-robot' : 'fas fa-user';
  const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  
  messageDiv.innerHTML = `
    <div class="message-avatar">
      <i class="${avatarIcon}"></i>
    </div>
    <div class="message-content">
      <p>${text}</p>
      <span class="message-time">${time}</span>
    </div>
  `;
  
  chatMessages.appendChild(messageDiv);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Show typing indicator
function showTypingIndicator() {
  const chatMessages = document.getElementById('chatMessages');
  const typingDiv = document.createElement('div');
  typingDiv.className = 'message ai-message typing-indicator';
  typingDiv.id = 'typingIndicator';
  
  typingDiv.innerHTML = `
    <div class="message-avatar">
      <i class="fas fa-robot"></i>
    </div>
    <div class="message-content">
      <p>AI is thinking...</p>
      <div class="typing-dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  `;
  
  chatMessages.appendChild(typingDiv);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Hide typing indicator
function hideTypingIndicator() {
  const typingIndicator = document.getElementById('typingIndicator');
  if (typingIndicator) {
    typingIndicator.remove();
  }
}

// Display generated playlist
function displayPlaylist(title, tracks) {
  const playlistSection = document.getElementById('playlistSection');
  const playlistTitle = document.getElementById('playlistTitle');
  const playlistTracks = document.getElementById('playlistTracks');

  if (!playlistSection || !playlistTitle || !playlistTracks) {
    console.error('Playlist elements not found');
    return;
  }

  playlistTitle.textContent = title;

  // Ensure tracks have all required properties
  const processedTracks = tracks.map(track => ({
    ...track,
    downloads: track.downloads || { acapella: true, instrumental: true, extended: true }
  }));

  const tracksHTML = processedTracks.map((track, index) => createPlaylistItem(track, index + 1)).join('');

  playlistTracks.innerHTML = tracksHTML;
  playlistSection.style.display = 'block';

  // Scroll to playlist
  setTimeout(() => {
    playlistSection.scrollIntoView({ behavior: 'smooth' });
  }, 100);
}

// Function to create playlist item matching index.html structure
function createPlaylistItem(song, rank) {
  const isMobile = window.innerWidth <= 768;

  // Ensure all required properties exist
  const safeSong = {
    title: song.title || 'Unknown Title',
    artist: song.artist || 'Unknown Artist',
    cover: song.cover || 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop',
    genre: song.genre || 'Unknown',
    bpm: song.bpm || 120,
    key: song.key || 'C',
    status: song.status || 'monetizable',
    releaseDate: song.releaseDate || 'Unknown',
    youtubeUrl: song.youtubeUrl || '',
    downloads: song.downloads || { acapella: true, instrumental: true, extended: true }
  };

  if (isMobile) {
    return `
      <div class="chart-item mobile-view" data-song-id="${rank}">
        <div class="mobile-chart-main">
          <div class="song-info">
            <img src="${safeSong.cover}" alt="${safeSong.title}" class="song-cover"
                 onclick="openYouTubeVideo('${safeSong.youtubeUrl}')"
                 title="Watch on YouTube">
            <div class="song-details">
              <h3>${safeSong.title}</h3>
              <p>${safeSong.artist}</p>
              <span class="genre-tag">${safeSong.genre}</span>
            </div>
          </div>
          <div class="mobile-chart-meta">
            <div class="mobile-meta-item">
              <span class="meta-label">BPM:</span>
              <span class="meta-value">${safeSong.bpm}</span>
            </div>
            <div class="mobile-meta-item">
              <span class="meta-label">Key:</span>
              <span class="meta-value">${safeSong.key}</span>
            </div>
            <div class="mobile-meta-item">
              <span class="meta-label">Status:</span>
              <span class="status-badge ${getStatusClass(safeSong.status)}">${getStatusText(safeSong.status)}</span>
            </div>
          </div>
        </div>
        <div class="download-menu">
          <button class="download-btn" onclick="openPlaylistDownloadModal('${safeSong.title.replace(/'/g, "\\'")}', '${safeSong.artist.replace(/'/g, "\\'")}', ${JSON.stringify(safeSong.downloads)})">
            <i class="fas fa-download"></i>
            Downloads
          </button>
        </div>
      </div>
    `;
  } else {
    return `
      <div class="chart-item">
        <div class="rank">${rank}</div>
        <div class="song-info">
          <img src="${safeSong.cover}" alt="${safeSong.title}" class="song-cover"
               onclick="openYouTubeVideo('${safeSong.youtubeUrl}')"
               title="Watch on YouTube">
          <div class="song-details">
            <h3>${safeSong.title}</h3>
            <p>${safeSong.artist}</p>
            <span class="genre-tag">${safeSong.genre}</span>
          </div>
        </div>
        <div class="bpm">${safeSong.bpm}</div>
        <div class="key">${safeSong.key}</div>
        <div class="status-badge ${getStatusClass(safeSong.status)}">${getStatusText(safeSong.status)}</div>
        <div class="release-date">${safeSong.releaseDate}</div>
        <div class="download-menu">
          <button class="download-btn" onclick="openPlaylistDownloadModal('${safeSong.title.replace(/'/g, "\\'")}', '${safeSong.artist.replace(/'/g, "\\'")}', ${JSON.stringify(safeSong.downloads)})">
            <i class="fas fa-download"></i>
            Downloads
          </button>
        </div>
      </div>
    `;
  }
}

// Send message function
function sendMessage() {
  const input = document.getElementById('chatInput');
  const message = input.value.trim();
  
  if (message && !isGenerating) {
    generatePlaylist(message);
    input.value = '';
  }
}

// Fill input with suggestion
function fillInput(text) {
  document.getElementById('chatInput').value = text;
}

// Playlist actions
function downloadPlaylist() {
  if (currentPlaylist.length > 0) {
    alert(`Downloading playlist with ${currentPlaylist.length} tracks...\n\nThis would initiate downloads for all tracks in the playlist.`);
  }
}

function regeneratePlaylist() {
  if (currentPlaylist.length > 0) {
    const lastMessage = document.querySelector('.user-message:last-of-type .message-content p');
    if (lastMessage) {
      generatePlaylist(lastMessage.textContent);
    }
  }
}

// Track actions
function playTrack(index) {
  const track = currentPlaylist[index];
  alert(`Now playing: ${track.title} by ${track.artist}`);
}

function downloadTrack(index) {
  const track = currentPlaylist[index];
  alert(`Downloading: ${track.title} by ${track.artist}`);
}

// YouTube Integration
function openYouTubeVideo(youtubeUrl, songTitle = 'music video') {
  if (youtubeUrl && youtubeUrl !== '') {
    window.open(youtubeUrl, '_blank');
  } else {
    // Fallback: search for the song on YouTube
    const searchUrl = `https://www.youtube.com/results?search_query=${encodeURIComponent(songTitle)}`;
    window.open(searchUrl, '_blank');
  }
}

// Download Modal for Playlist
function openPlaylistDownloadModal(title, artist, downloads) {
  // Create a simple modal for playlist downloads
  const modal = document.createElement('div');
  modal.className = 'modal-overlay';
  modal.innerHTML = `
    <div class="modal-container">
      <div class="modal-header">
        <h2 class="modal-title">Download Options</h2>
        <button class="modal-close" onclick="this.closest('.modal-overlay').remove()">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="modal-content">
        <div class="download-options">
          <h3>${title}</h3>
          <p>by ${artist}</p>
          <div class="download-sections">
            <div class="download-section">
              <h4>Acapella Version</h4>
              <button class="download-section-btn ${downloads.acapella ? 'available' : 'unavailable'}"
                      ${downloads.acapella ? `onclick="downloadFile('${title}', 'acapella')"` : 'disabled'}>
                <i class="fas fa-${downloads.acapella ? 'download' : 'lock'}"></i>
                ${downloads.acapella ? 'Download' : 'Not Available'}
              </button>
            </div>
            <div class="download-section">
              <h4>Instrumental Version</h4>
              <button class="download-section-btn ${downloads.instrumental ? 'available' : 'unavailable'}"
                      ${downloads.instrumental ? `onclick="downloadFile('${title}', 'instrumental')"` : 'disabled'}>
                <i class="fas fa-${downloads.instrumental ? 'download' : 'lock'}"></i>
                ${downloads.instrumental ? 'Download' : 'Not Available'}
              </button>
            </div>
            <div class="download-section">
              <h4>Extended Version</h4>
              <button class="download-section-btn ${downloads.extended ? 'available' : 'unavailable'}"
                      ${downloads.extended ? `onclick="downloadFile('${title}', 'extended')"` : 'disabled'}>
                <i class="fas fa-${downloads.extended ? 'download' : 'lock'}"></i>
                ${downloads.extended ? 'Download' : 'Not Available'}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  `;

  document.body.appendChild(modal);
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';

  // Close modal when clicking outside
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.remove();
      document.body.style.overflow = '';
    }
  });
}

// Download file function
function downloadFile(title, type) {
  alert(`Downloading ${title} - ${type} version...`);
  // Close modal after download
  document.querySelector('.modal-overlay').remove();
  document.body.style.overflow = '';
}

// Initialize page
document.addEventListener('DOMContentLoaded', () => {
  // Enter key to send message
  document.getElementById('chatInput').addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      sendMessage();
    }
  });
  
  // Auto-focus chat input
  document.getElementById('chatInput').focus();
  
  // Add some CSS for typing indicator animation
  const style = document.createElement('style');
  style.textContent = `
    .typing-dots {
      display: flex;
      gap: 4px;
      margin-top: 8px;
    }
    
    .typing-dots span {
      width: 6px;
      height: 6px;
      background-color: var(--accent-blue);
      border-radius: 50%;
      animation: typing 1.4s infinite ease-in-out;
    }
    
    .typing-dots span:nth-child(1) { animation-delay: -0.32s; }
    .typing-dots span:nth-child(2) { animation-delay: -0.16s; }
    
    @keyframes typing {
      0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
      40% { transform: scale(1); opacity: 1; }
    }
  `;
  document.head.appendChild(style);
});
