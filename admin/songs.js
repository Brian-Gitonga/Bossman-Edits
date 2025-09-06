// Songs Management Functionality

// Global variables for data management
let songsData = [];
let songsStats = {
  totalSongs: 0,
  monetizableSongs: 0,
  totalDownloads: 0
};

let currentPage = 1;
let songsPerPage = 10;
let filteredSongs = [...songsData];
let editingSongId = null;

// Initialize songs management
function initializeSongs() {
  loadSongsTable();
  setupFilters();
  setupPagination();
}

// Load songs table from backend
async function loadSongsTable() {
  const tbody = document.getElementById('songsTableBody');
  if (!tbody) return;

  try {
    const params = new URLSearchParams({
      page: currentPage,
      limit: songsPerPage,
      search: document.getElementById('searchSongs')?.value || '',
      genre: document.getElementById('genreFilter')?.value || '',
      status: document.getElementById('statusFilter')?.value || ''
    });

    const response = await fetch(`/admin/api/songs/list.php?${params}`);
    const result = await response.json();

    if (result.success) {
      songsData = result.data.songs;
      filteredSongs = songsData;

      const songsHTML = songsData.map(song => `
        <tr>
          <td class="song-cover-cell">
            <img src="${song.cover}" alt="${song.title}" class="song-cover-thumb">
          </td>
          <td class="song-details">
            <div class="song-title">${song.title}</div>
            <div class="song-artist">${song.artist}</div>
          </td>
          <td>
            <span class="genre-badge genre-${song.genre}">${song.genre}</span>
          </td>
          <td>${song.bpm}</td>
          <td>${song.key}</td>
          <td>
            <span class="status-badge status-${song.status}">${song.status}</span>
          </td>
          <td class="downloads-count">${song.downloads}</td>
          <td>${formatDate(song.releaseDate)}</td>
          <td class="table-actions">
            <button class="action-btn edit" onclick="editSong(${song.id})" title="Edit">
              <i class="fas fa-edit"></i>
            </button>
            <button class="action-btn delete" onclick="deleteSong(${song.id})" title="Delete">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>
      `).join('');

      tbody.innerHTML = songsHTML;
      updatePaginationInfo(result.data.totalPages, result.data.totalSongs);
    } else {
      showNotification('Failed to load songs', 'error');
    }
  } catch (error) {
    console.error('Error loading songs:', error);
    showNotification('Error loading songs', 'error');
  }
}

// Setup filters
function setupFilters() {
  const searchInput = document.getElementById('searchSongs');
  const genreFilter = document.getElementById('genreFilter');
  const statusFilter = document.getElementById('statusFilter');
  
  if (searchInput) {
    searchInput.addEventListener('input', filterSongs);
  }
  
  if (genreFilter) {
    genreFilter.addEventListener('change', filterSongs);
  }
  
  if (statusFilter) {
    statusFilter.addEventListener('change', filterSongs);
  }
}

// Filter songs
function filterSongs() {
  const searchTerm = document.getElementById('searchSongs').value.toLowerCase();
  const genreFilter = document.getElementById('genreFilter').value;
  const statusFilter = document.getElementById('statusFilter').value;
  
  filteredSongs = songsData.filter(song => {
    const matchesSearch = song.title.toLowerCase().includes(searchTerm) || 
                         song.artist.toLowerCase().includes(searchTerm);
    const matchesGenre = !genreFilter || song.genre === genreFilter;
    const matchesStatus = !statusFilter || song.status === statusFilter;
    
    return matchesSearch && matchesGenre && matchesStatus;
  });
  
  currentPage = 1;
  loadSongsTable();
}

// Pagination
function setupPagination() {
  updatePaginationInfo();
}

function changePage(direction) {
  const totalPages = Math.ceil(filteredSongs.length / songsPerPage);
  const newPage = currentPage + direction;
  
  if (newPage >= 1 && newPage <= totalPages) {
    currentPage = newPage;
    loadSongsTable();
  }
}

function updatePaginationInfo() {
  const totalPages = Math.ceil(filteredSongs.length / songsPerPage);
  const pageInfo = document.getElementById('pageInfo');
  const prevBtn = document.getElementById('prevPage');
  const nextBtn = document.getElementById('nextPage');
  
  if (pageInfo) {
    pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
  }
  
  if (prevBtn) {
    prevBtn.disabled = currentPage === 1;
  }
  
  if (nextBtn) {
    nextBtn.disabled = currentPage === totalPages;
  }
}

// Modal functions
function openAddSongModal() {
  editingSongId = null;
  document.getElementById('songModalTitle').textContent = 'Add New Song';
  document.getElementById('songForm').reset();
  clearCoverPreview();
  document.getElementById('songModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function editSong(songId) {
  const song = songsData.find(s => s.id === songId);
  if (!song) return;
  
  editingSongId = songId;
  document.getElementById('songModalTitle').textContent = 'Edit Song';
  
  // Populate form
  document.getElementById('songTitle').value = song.title;
  document.getElementById('artistName').value = song.artist;
  document.getElementById('songGenre').value = song.genre;
  document.getElementById('songBPM').value = song.bpm;
  document.getElementById('songKey').value = song.key;
  document.getElementById('youtubeUrl').value = song.youtubeUrl || '';
  document.getElementById('monetizationStatus').value = song.status;
  document.getElementById('releaseDate').value = song.releaseDate;
  
  // Show cover preview
  if (song.cover) {
    showCoverPreview(song.cover);
  }
  
  document.getElementById('songModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeSongModal() {
  document.getElementById('songModal').classList.remove('active');
  document.body.style.overflow = '';
  editingSongId = null;
}

function deleteSong(songId) {
  const song = songsData.find(s => s.id === songId);
  if (!song) return;
  
  if (confirm(`Are you sure you want to delete "${song.title}"?`)) {
    songsData = songsData.filter(s => s.id !== songId);
    filterSongs();
    showNotification('Song deleted successfully', 'success');
  }
}

// Image input switching
function switchImageInput(type) {
  const uploadArea = document.getElementById('coverUploadArea');
  const urlArea = document.getElementById('coverUrlArea');
  const tabs = document.querySelectorAll('.tab-btn');

  tabs.forEach(tab => tab.classList.remove('active'));

  if (type === 'upload') {
    uploadArea.style.display = 'block';
    urlArea.style.display = 'none';
    tabs[0].classList.add('active');
    clearCoverUrl();
  } else {
    uploadArea.style.display = 'none';
    urlArea.style.display = 'block';
    tabs[1].classList.add('active');
    clearCoverPreview();
  }
}

// Cover image handling
function handleCoverUpload(input) {
  handleFileUpload(input, (dataUrl, file) => {
    showCoverPreview(dataUrl);
  });
}

function handleCoverUrl(input) {
  const url = input.value.trim();
  if (url) {
    // Validate URL format
    try {
      new URL(url);
      showCoverUrlPreview(url);
    } catch (e) {
      showNotification('Please enter a valid image URL', 'error');
      input.value = '';
    }
  } else {
    clearCoverUrlPreview();
  }
}

function showCoverPreview(src) {
  const placeholder = document.querySelector('.upload-placeholder');
  const preview = document.getElementById('coverPreview');
  const previewImg = document.getElementById('coverPreviewImg');

  placeholder.style.display = 'none';
  preview.style.display = 'block';
  previewImg.src = src;
}

function showCoverUrlPreview(src) {
  const urlArea = document.getElementById('coverUrlArea');
  const preview = document.getElementById('coverUrlPreview');
  const previewImg = document.getElementById('coverUrlPreviewImg');

  preview.style.display = 'block';
  previewImg.src = src;

  // Handle image load error
  previewImg.onerror = function() {
    showNotification('Failed to load image from URL', 'error');
    clearCoverUrlPreview();
  };
}

function removeCoverImage() {
  clearCoverPreview();
  document.getElementById('songCover').value = '';
}

function removeCoverUrl() {
  clearCoverUrlPreview();
  document.getElementById('coverUrl').value = '';
}

function clearCoverPreview() {
  const placeholder = document.querySelector('.upload-placeholder');
  const preview = document.getElementById('coverPreview');

  placeholder.style.display = 'block';
  preview.style.display = 'none';
}

function clearCoverUrlPreview() {
  const preview = document.getElementById('coverUrlPreview');
  preview.style.display = 'none';
}

// Audio input switching
function switchAudioInput(type, inputType) {
  const uploadArea = document.getElementById(`${type}UploadArea`);
  const urlArea = document.getElementById(`${type}UrlArea`);
  const tabs = uploadArea.parentElement.querySelectorAll('.audio-tab-btn');

  tabs.forEach(tab => tab.classList.remove('active'));

  if (inputType === 'upload') {
    uploadArea.style.display = 'block';
    urlArea.style.display = 'none';
    tabs[0].classList.add('active');
    // Clear URL input
    document.getElementById(`${type}Url`).value = '';
    document.getElementById(`${type}UrlInfo`).style.display = 'none';
  } else {
    uploadArea.style.display = 'none';
    urlArea.style.display = 'block';
    tabs[1].classList.add('active');
    // Clear file input
    document.getElementById(`${type}File`).value = '';
    document.getElementById(`${type}Info`).style.display = 'none';
  }
}

// Audio file handling
function handleAudioUpload(input, type) {
  const file = input.files[0];
  const infoElement = document.getElementById(`${type}Info`);

  if (file) {
    // Validate file type
    const allowedTypes = ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg', 'audio/m4a'];
    if (!allowedTypes.includes(file.type)) {
      showNotification('Please select a valid audio file (MP3, WAV, OGG, M4A)', 'error');
      input.value = '';
      return;
    }

    // Validate file size (max 50MB)
    if (file.size > 50 * 1024 * 1024) {
      showNotification('Audio file size must be less than 50MB', 'error');
      input.value = '';
      return;
    }

    infoElement.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
    infoElement.style.display = 'block';
  } else {
    infoElement.style.display = 'none';
  }
}

function handleAudioUrl(input, type) {
  const url = input.value.trim();
  const infoElement = document.getElementById(`${type}UrlInfo`);

  if (url) {
    // Validate URL format
    try {
      new URL(url);
      // Check if URL looks like an audio file
      const audioExtensions = ['.mp3', '.wav', '.ogg', '.m4a', '.aac'];
      const hasAudioExtension = audioExtensions.some(ext => url.toLowerCase().includes(ext));

      if (hasAudioExtension) {
        infoElement.textContent = `Audio URL: ${url.substring(0, 50)}${url.length > 50 ? '...' : ''}`;
        infoElement.style.display = 'block';
      } else {
        showNotification('URL should point to an audio file (.mp3, .wav, .ogg, .m4a)', 'warning');
        infoElement.textContent = `URL: ${url.substring(0, 50)}${url.length > 50 ? '...' : ''}`;
        infoElement.style.display = 'block';
      }
    } catch (e) {
      showNotification('Please enter a valid audio URL', 'error');
      input.value = '';
      infoElement.style.display = 'none';
    }
  } else {
    infoElement.style.display = 'none';
  }
}

// Form submission
document.addEventListener('DOMContentLoaded', () => {
  const songForm = document.getElementById('songForm');
  if (songForm) {
    songForm.addEventListener('submit', (e) => {
      e.preventDefault();
      
      if (!validateForm(songForm)) {
        return;
      }
      
      const formData = new FormData(songForm);
      const songData = {
        title: document.getElementById('songTitle').value,
        artist: document.getElementById('artistName').value,
        genre: document.getElementById('songGenre').value,
        bpm: parseInt(document.getElementById('songBPM').value),
        key: document.getElementById('songKey').value,
        youtubeUrl: document.getElementById('youtubeUrl').value,
        status: document.getElementById('monetizationStatus').value,
        releaseDate: document.getElementById('releaseDate').value,
        cover: document.getElementById('coverPreviewImg').src || 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=48&h=48&fit=crop'
      };
      
      if (editingSongId) {
        // Update existing song
        const songIndex = songsData.findIndex(s => s.id === editingSongId);
        if (songIndex !== -1) {
          songsData[songIndex] = { ...songsData[songIndex], ...songData };
          showNotification('Song updated successfully', 'success');
        }
      } else {
        // Add new song
        const newSong = {
          id: Date.now(),
          ...songData,
          downloads: 0,
          files: {
            acapella: !!document.getElementById('acapellaFile').files[0],
            instrumental: !!document.getElementById('instrumentalFile').files[0],
            extended: !!document.getElementById('extendedFile').files[0]
          }
        };
        songsData.unshift(newSong);
        showNotification('Song added successfully', 'success');
      }
      
      closeSongModal();
      filterSongs();
    });
  }
  
  // Initialize songs management
  if (document.getElementById('songsTableBody')) {
    initializeSongs();
  }
});

// Export songs
function exportSongs() {
  const exportData = filteredSongs.map(song => ({
    Title: song.title,
    Artist: song.artist,
    Genre: song.genre,
    BPM: song.bpm,
    Key: song.key,
    Status: song.status,
    Downloads: song.downloads,
    'Release Date': song.releaseDate,
    'YouTube URL': song.youtubeUrl || ''
  }));
  
  exportToCSV(exportData, 'bossman-edits-songs.csv');
  showNotification('Songs exported successfully', 'success');
}

// Utility functions
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

// Handle audio file uploads
document.addEventListener('change', (e) => {
  if (e.target.type === 'file' && e.target.accept === 'audio/*') {
    const file = e.target.files[0];
    const infoElement = document.getElementById(e.target.id.replace('File', 'Info'));
    
    if (file && infoElement) {
      infoElement.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
      infoElement.style.display = 'block';
    } else if (infoElement) {
      infoElement.style.display = 'none';
    }
  }
});
