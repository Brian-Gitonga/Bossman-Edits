// Sample data for DJ songs
let songsPerPage = 20;
let currentPage = 1;
const sampleSongs = [
  {
    rank: 1,
    isNew: true,
    title: "Midnight Vibes (DJ Remix)",
    artist: "DJ Kenzo ft. Sauti Sol",
    cover: "/electronic-music-album-cover-with-neon-colors.png",
    bpm: 128,
    key: "Am",
    status: "monetizable",
    releaseDate: "Aug 18, 2025",
    genre: "Afrobeat",
    youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ",
    downloads: {
      acapella: true,
      instrumental: true,
      extended: true,
    },
  },
  {
    rank: 2,
    isNew: false,
    title: "Afrobeat Fusion",
    artist: "DJ Maphorisa x Kabza De Small",
    cover: "/afrobeat-album-cover-with-african-patterns.png",
    bpm: 112,
    key: "Gm",
    status: "limited",
    releaseDate: "Aug 15, 2025",
    genre: "Afrobeat",
    youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ",
    downloads: {
      acapella: false,
      instrumental: true,
      extended: true,
    },
  },
  {
    rank: 3,
    isNew: true,
    title: "Electronic Dreams",
    artist: "DJ Snake x Diplo",
    cover: "/electronic-dance-music-cover-with-geometric-shapes.png",
    bpm: 140,
    key: "Dm",
    status: "monetizable",
    releaseDate: "Aug 16, 2025",
    genre: "Electronic",
    downloads: {
      acapella: true,
      instrumental: false,
      extended: true,
    },
  },
  {
    rank: 4,
    isNew: false,
    title: "Tropical House Mix",
    artist: "Kygo ft. Ed Sheeran",
    cover: "/tropical-house-music-cover-with-palm-trees-and-sun.png",
    bpm: 124,
    key: "C",
    status: "blocked",
    releaseDate: "Aug 12, 2025",
    genre: "Tropical House",
    downloads: {
      acapella: false,
      instrumental: false,
      extended: false,
    },
  },
  {
    rank: 5,
    isNew: true,
    title: "Bass Drop Anthem",
    artist: "Skrillex x Marshmello",
    cover: "/dubstep-album-cover-with-dark-colors-and-lightning.png",
    bpm: 150,
    key: "F#m",
    status: "monetizable",
    releaseDate: "Aug 19, 2025",
    genre: "Dubstep",
    downloads: {
      acapella: true,
      instrumental: true,
      extended: true,
    },
  },
]

// Function to get status badge class
function getStatusClass(status) {
  switch (status) {
    case "monetizable":
      return "status-monetizable"
    case "blocked":
      return "status-blocked"
    case "limited":
      return "status-limited"
    default:
      return "status-monetizable"
  }
}

// Function to get status text
function getStatusText(status) {
  switch (status) {
    case "monetizable":
      return "Monetizable"
    case "blocked":
      return "Blocked"
    case "limited":
      return "Not monetizable"
    default:
      return "Monetizable"
  }
}

// Function to create download options
function createDownloadOptions(downloads) {
  const options = [
    { key: "acapella", label: "Acapella", icon: "fas fa-microphone" },
    { key: "instrumental", label: "Instrumentals", icon: "fas fa-music" },
    { key: "extended", label: "Extended", icon: "fas fa-expand-arrows-alt" },
  ]

  return options
    .map((option) => {
      const isEnabled = downloads[option.key]
      const disabledClass = isEnabled ? "" : "disabled"
      const clickHandler = isEnabled ? `onclick="downloadFile('${option.key}', '${option.label}')"` : ""

      return `
            <a href="#" class="${disabledClass}" ${clickHandler}>
                <i class="${option.icon}"></i>
                ${option.label}
            </a>
        `
    })
    .join("")
}

// Function to render chart items
function renderChart() {
  renderFilteredChart(sampleSongs)
}

// Function to create mobile-friendly chart item
function createChartItem(song, index) {
  const isMobile = window.innerWidth <= 768

  if (isMobile) {
    return `
      <div class="chart-item mobile-view" data-song-id="${index}">
        <div class="mobile-chart-main">
          <div class="song-info">
            <img src="${song.cover}" alt="${song.title}" class="song-cover"
                 onclick="openYouTubeVideo('${song.youtubeUrl || ''}')"
                 title="Watch on YouTube">
            <div class="song-details">
              <h3>${song.title}</h3>
              <p>${song.artist}</p>
              <span class="genre-tag">${song.genre}</span>
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 8px;">
            <div class="rank ${song.isNew ? "new" : ""}" style="font-size: 18px;">${song.rank}</div>
            <button class="mobile-expand-btn" onclick="toggleMobileDetails(${index})">
              <i class="fas fa-chevron-down"></i>
            </button>
          </div>
        </div>
        <div class="mobile-chart-details" id="details-${index}">
          <div class="mobile-detail-row">
            <span class="mobile-detail-label">BPM</span>
            <span class="mobile-detail-value">${song.bpm}</span>
          </div>
          <div class="mobile-detail-row">
            <span class="mobile-detail-label">Key</span>
            <span class="mobile-detail-value">${song.key}</span>
          </div>
          <div class="mobile-detail-row">
            <span class="mobile-detail-label">Status</span>
            <span class="mobile-detail-value">
              <span class="status-badge ${getStatusClass(song.status)}">${getStatusText(song.status)}</span>
            </span>
          </div>
          <div class="mobile-detail-row">
            <span class="mobile-detail-label">Release Date</span>
            <span class="mobile-detail-value">${song.releaseDate}</span>
          </div>
        </div>
        <div class="download-menu">
          <button class="download-btn" onclick="openDownloadModal({
            title: '${song.title}',
            artist: '${song.artist}',
            downloads: {
              acapella: ${song.downloads.acapella},
              instrumental: ${song.downloads.instrumental},
              extended: ${song.downloads.extended}
            }
          })">
            <i class="fas fa-download"></i>
            Downloads
          </button>
        </div>
      </div>
    `
  } else {
    return `
      <div class="chart-item">
        <div class="rank ${song.isNew ? "new" : ""}">${song.rank}</div>
        <div class="song-info">
          <img src="${song.cover}" alt="${song.title}" class="song-cover"
               onclick="openYouTubeVideo('${song.youtubeUrl || ''}')"
               title="Watch on YouTube">
          <div class="song-details">
            <h3>${song.title}</h3>
            <p>${song.artist}</p>
            <span class="genre-tag">${song.genre}</span>
          </div>
        </div>
        <div class="bpm">${song.bpm}</div>
        <div class="key">${song.key}</div>
        <div class="status-badge ${getStatusClass(song.status)}">${getStatusText(song.status)}</div>
        <div class="release-date">${song.releaseDate}</div>
        <div class="download-menu">
          <button class="download-btn" onclick="openDownloadModal({
            title: '${song.title}',
            artist: '${song.artist}',
            downloads: {
              acapella: ${song.downloads.acapella},
              instrumental: ${song.downloads.instrumental},
              extended: ${song.downloads.extended}
            }
          })">
            <i class="fas fa-download"></i>
            Downloads
          </button>
        </div>
      </div>
    `
  }
}

// Function to handle download clicks
function downloadFile(type, label) {
  alert(`Downloading ${label} file...`)
  // In a real application, this would trigger an actual download
}

// Modal functionality
let currentSongData = null

function openDownloadModal(songData) {
  currentSongData = songData
  const modal = document.getElementById('downloadModal')
  const modalTitle = document.getElementById('modalSongTitle')

  modalTitle.textContent = `${songData.title} - ${songData.artist}`

  // Update availability status for each section
  updateSectionStatus('acapella', songData.downloads.acapella)
  updateSectionStatus('instrumental', songData.downloads.instrumental)
  updateSectionStatus('extended', songData.downloads.extended)

  modal.classList.add('active')
  document.body.style.overflow = 'hidden'
}

function closeDownloadModal() {
  const modal = document.getElementById('downloadModal')
  modal.classList.remove('active')
  document.body.style.overflow = ''
  currentSongData = null
}

function updateSectionStatus(type, isAvailable) {
  const statusElement = document.getElementById(`${type}Status`)
  const badge = statusElement.querySelector('.status-badge')
  const button = statusElement.querySelector('.download-section-btn')

  if (isAvailable) {
    badge.textContent = 'Available'
    badge.className = 'status-badge available'
    button.disabled = false
    button.innerHTML = '<i class="fas fa-download"></i> Download'
  } else {
    badge.textContent = 'Unavailable'
    badge.className = 'status-badge unavailable'
    button.disabled = true
    button.innerHTML = '<i class="fas fa-lock"></i> Unavailable'
  }
}

function handleModalDownload(type) {
  if (currentSongData && currentSongData.downloads[type]) {
    const typeLabels = {
      acapella: 'Acapella',
      instrumental: 'Instrumental',
      extended: 'Extended'
    }

    alert(`Downloading ${typeLabels[type]} version of "${currentSongData.title}"...`)
    // In a real application, this would trigger the actual download

    // Close modal after download
    setTimeout(() => {
      closeDownloadModal()
    }, 1000)
  }
}

// Function to handle dropdown interactions
function initializeDropdowns() {
  const dropdowns = document.querySelectorAll(".dropdown")

  dropdowns.forEach((dropdown) => {
    const btn = dropdown.querySelector(".dropdown-btn")
    const content = dropdown.querySelector(".dropdown-content")
    const links = content.querySelectorAll("a")

    links.forEach((link) => {
      link.addEventListener("click", (e) => {
        e.preventDefault()
        const linkText = link.textContent.trim()
        btn.querySelector("span").textContent = linkText
        content.style.display = "none"

        // Handle filtering based on dropdown type
        handleFilterChange(btn.querySelector("span").textContent, linkText)
      })
    })
  })
}

// Function to handle view toggle
function initializeViewToggle() {
  const viewBtns = document.querySelectorAll(".view-btn")

  viewBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      viewBtns.forEach((b) => b.classList.remove("active"))
      btn.classList.add("active")
    })
  })
}

// Function to handle filter changes
function handleFilterChange(filterType, filterValue) {
  console.log(`Filter changed: ${filterType} = ${filterValue}`)

  // Handle genre filtering
  if (filterType === 'All Genres' || filterValue.includes('Genres') || filterValue.includes('Afrobeat') || filterValue.includes('Bongo') || filterValue.includes('Kenyan')) {
    filterByGenre(filterValue)
  }
}

// Function to filter songs by genre
function filterByGenre(selectedGenre) {
  let filteredSongs = sampleSongs

  if (selectedGenre !== 'All Genres') {
    filteredSongs = sampleSongs.filter(song => {
      const genre = song.genre.toLowerCase()
      const selected = selectedGenre.toLowerCase()

      if (selected.includes('afrobeat')) return genre.includes('afrobeat')
      if (selected.includes('bongo')) return genre.includes('bongo')
      if (selected.includes('kenyan')) return genre.includes('kenyan')
      if (selected.includes('electronic')) return genre.includes('electronic')
      if (selected.includes('tropical')) return genre.includes('tropical')
      if (selected.includes('dubstep')) return genre.includes('dubstep')

      return true
    })
  }

  renderFilteredChart(filteredSongs)
}

// Function to render filtered chart
function renderFilteredChart(songs) {
  const chartBody = document.getElementById("chartBody")

  // Calculate pagination
  const totalSongs = songs.length
  const startIndex = (currentPage - 1) * songsPerPage
  const endIndex = Math.min(startIndex + songsPerPage, totalSongs)
  const paginatedSongs = songs.slice(startIndex, endIndex)

  // Render songs with correct ranking
  const chartHTML = paginatedSongs
    .map((song, index) => createChartItem({...song, rank: startIndex + index + 1}, startIndex + index))
    .join("")

  chartBody.innerHTML = chartHTML

  // Update chart info
  updateChartInfo(startIndex + 1, endIndex, totalSongs)
}

// Update chart info display
function updateChartInfo(start, end, total) {
  const chartInfo = document.getElementById('chartInfo')
  if (chartInfo) {
    chartInfo.textContent = `Showing ${start}-${end} of ${total} songs`
  }
}

// Mobile interaction functions
function toggleMobileDetails(index) {
  const details = document.getElementById(`details-${index}`)
  const button = document.querySelector(`[data-song-id="${index}"] .mobile-expand-btn`)

  if (details && button) {
    details.classList.toggle('expanded')
    button.classList.toggle('expanded')
  }
}

function toggleMobileDownloads(index) {
  const downloads = document.getElementById(`downloads-${index}`)
  const menu = downloads?.parentElement

  // Close all other open download menus first
  document.querySelectorAll('.download-menu.active').forEach(activeMenu => {
    if (activeMenu !== menu) {
      activeMenu.classList.remove('active')
    }
  })

  if (menu) {
    menu.classList.toggle('active')
  }
}

// Enhanced mobile touch handling
function initializeMobileTouchHandling() {
  // Close download menus when clicking outside
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.download-menu')) {
      document.querySelectorAll('.download-menu.active').forEach(menu => {
        menu.classList.remove('active')
      })
    }
  })

  // Handle download button clicks for desktop
  document.addEventListener('click', (e) => {
    const downloadBtn = e.target.closest('.download-btn')
    if (downloadBtn && window.innerWidth <= 768) {
      e.preventDefault()
      e.stopPropagation()

      const menu = downloadBtn.closest('.download-menu')
      const isActive = menu.classList.contains('active')

      // Close all other menus
      document.querySelectorAll('.download-menu.active').forEach(activeMenu => {
        if (activeMenu !== menu) {
          activeMenu.classList.remove('active')
        }
      })

      // Toggle current menu
      menu.classList.toggle('active', !isActive)
    }
  })

  // Handle touch events for better mobile experience
  document.addEventListener('touchstart', (e) => {
    // Add touch feedback for interactive elements
    const target = e.target.closest('.download-btn, .mobile-expand-btn, .carousel-btn, .profile-btn')
    if (target) {
      target.style.transform = 'scale(0.95)'
    }
  })

  document.addEventListener('touchend', (e) => {
    // Remove touch feedback
    const target = e.target.closest('.download-btn, .mobile-expand-btn, .carousel-btn, .profile-btn')
    if (target) {
      setTimeout(() => {
        target.style.transform = ''
      }, 150)
    }
  })

  // Prevent dropdown from closing when clicking inside
  document.addEventListener('click', (e) => {
    if (e.target.closest('.download-options')) {
      e.stopPropagation()
    }
  })
}

// Handle window resize to re-render chart with appropriate layout
function handleResize() {
  // Chart is now handled by PHP, no need to re-render
  // const currentSongs = getCurrentFilteredSongs() || sampleSongs
  // renderFilteredChart(currentSongs)
}

function getCurrentFilteredSongs() {
  // This would normally track the current filter state
  // For now, return all songs
  return sampleSongs
}

// Helper function to get current filtered songs
function getCurrentFilteredSongs() {
  // This would normally get the currently filtered songs based on active filters
  // For now, return all sample songs
  return sampleSongs;
}

// Initialize the application
document.addEventListener("DOMContentLoaded", () => {
  // Don't render chart - it's now handled by PHP
  // renderChart()
  initializeDropdowns()
  initializeViewToggle()
  initializeMobileTouchHandling()
  initializeModal()
  initializeSongsPerPageDropdown()
  updateHeaderAuth()

  // Add resize listener for responsive table
  window.addEventListener('resize', debounce(handleResize, 250))
})

// Initialize modal functionality
function initializeModal() {
  const modal = document.getElementById('downloadModal')
  const closeBtn = document.getElementById('closeModal')

  // Close modal when clicking close button
  closeBtn.addEventListener('click', closeDownloadModal)

  // Close modal when clicking backdrop
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      closeDownloadModal()
    }
  })

  // Close modal with Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('active')) {
      closeDownloadModal()
    }
  })

  // Add event listeners to download section buttons
  document.querySelectorAll('.download-section-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const type = btn.getAttribute('data-type')
      handleModalDownload(type)
    })
  })
}

// Debounce function to limit resize event calls
function debounce(func, wait) {
  let timeout
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout)
      func(...args)
    }
    clearTimeout(timeout)
    timeout = setTimeout(later, wait)
  }
}

// Navigation links should work normally - removed preventDefault to allow proper navigation
// The active class is now handled by PHP in the header component based on current page

// Add search functionality
document.querySelector(".search input").addEventListener("input", (e) => {
  const searchTerm = e.target.value.toLowerCase()
  // In a real application, this would filter the chart results
  console.log("Searching for:", searchTerm)
})

// Carousel functionality
let currentSlide = 0
const totalSlides = 3

function changeSlide(direction) {
  currentSlide += direction

  if (currentSlide >= totalSlides) {
    currentSlide = 0
  } else if (currentSlide < 0) {
    currentSlide = totalSlides - 1
  }

  updateCarousel()
}

function goToSlide(slideIndex) {
  currentSlide = slideIndex
  updateCarousel()
}

function updateCarousel() {
  const track = document.getElementById('carouselTrack')
  const indicators = document.querySelectorAll('.indicator')

  if (track) {
    track.style.transform = `translateX(-${currentSlide * 33.333}%)`
  }

  // Update indicators
  indicators.forEach((indicator, index) => {
    indicator.classList.toggle('active', index === currentSlide)
  })
}

// Auto-play carousel
function startCarouselAutoPlay() {
  setInterval(() => {
    changeSlide(1)
  }, 5000) // Change slide every 5 seconds
}

// Initialize carousel auto-play when page loads
document.addEventListener('DOMContentLoaded', () => {
  setTimeout(startCarouselAutoPlay, 2000) // Start auto-play after 2 seconds
})

// Bulk Download Functionality
let selectedSongs = new Set()

function openBulkDownloadModal() {
  const modal = document.getElementById('bulkDownloadModal')
  populateBulkSongList()
  modal.classList.add('active')
  document.body.style.overflow = 'hidden'
}

function closeBulkDownloadModal() {
  const modal = document.getElementById('bulkDownloadModal')
  modal.classList.remove('active')
  document.body.style.overflow = ''
  selectedSongs.clear()
  updateSelectedCount()
}

function populateBulkSongList() {
  const songList = document.getElementById('bulkSongList')

  const songsHTML = sampleSongs.map((song, index) => `
    <div class="bulk-song-item">
      <input type="checkbox" class="bulk-song-checkbox" id="song-${index}"
             onchange="toggleSongSelection(${index})">
      <img src="${song.cover}" alt="${song.title}" class="bulk-song-cover">
      <div class="bulk-song-info">
        <div class="bulk-song-title">${song.title}</div>
        <div class="bulk-song-artist">${song.artist}</div>
      </div>
      <div class="bulk-song-types">
        <span class="bulk-type-badge ${song.downloads.acapella ? 'available' : 'unavailable'}">A</span>
        <span class="bulk-type-badge ${song.downloads.instrumental ? 'available' : 'unavailable'}">I</span>
        <span class="bulk-type-badge ${song.downloads.extended ? 'available' : 'unavailable'}">E</span>
      </div>
    </div>
  `).join('')

  songList.innerHTML = songsHTML
  updateSelectedCount()
}

function toggleSongSelection(index) {
  const checkbox = document.getElementById(`song-${index}`)

  if (checkbox.checked) {
    selectedSongs.add(index)
  } else {
    selectedSongs.delete(index)
  }

  updateSelectedCount()
}

function selectAllSongs() {
  sampleSongs.forEach((_, index) => {
    const checkbox = document.getElementById(`song-${index}`)
    checkbox.checked = true
    selectedSongs.add(index)
  })
  updateSelectedCount()
}

function deselectAllSongs() {
  sampleSongs.forEach((_, index) => {
    const checkbox = document.getElementById(`song-${index}`)
    checkbox.checked = false
  })
  selectedSongs.clear()
  updateSelectedCount()
}

function updateSelectedCount() {
  const countElement = document.getElementById('selectedCount')
  const confirmBtn = document.querySelector('.bulk-download-confirm-btn')

  countElement.textContent = selectedSongs.size
  confirmBtn.disabled = selectedSongs.size === 0
}

function confirmBulkDownload() {
  if (selectedSongs.size === 0) return

  const downloadType = document.querySelector('input[name="downloadType"]:checked').value
  const selectedSongsList = Array.from(selectedSongs).map(index => sampleSongs[index])

  let downloadCount = 0
  let downloadList = []

  selectedSongsList.forEach(song => {
    if (downloadType === 'all') {
      if (song.downloads.acapella) {
        downloadList.push(`${song.title} - Acapella`)
        downloadCount++
      }
      if (song.downloads.instrumental) {
        downloadList.push(`${song.title} - Instrumental`)
        downloadCount++
      }
      if (song.downloads.extended) {
        downloadList.push(`${song.title} - Extended`)
        downloadCount++
      }
    } else if (song.downloads[downloadType]) {
      downloadList.push(`${song.title} - ${downloadType.charAt(0).toUpperCase() + downloadType.slice(1)}`)
      downloadCount++
    }
  })

  if (downloadCount === 0) {
    alert('No files available for download with the selected filter.')
    return
  }

  const typeText = downloadType === 'all' ? 'All Available' : downloadType.charAt(0).toUpperCase() + downloadType.slice(1)

  alert(`Starting bulk download...\n\nType: ${typeText}\nSongs: ${selectedSongs.size}\nFiles: ${downloadCount}\n\nDownload would start for:\n${downloadList.slice(0, 5).join('\n')}${downloadList.length > 5 ? '\n...and more' : ''}`)

  closeBulkDownloadModal()
}

// YouTube Integration
function openYouTubeVideo(youtubeUrl, songTitle = 'music video') {
  if (youtubeUrl && youtubeUrl !== '') {
    window.open(youtubeUrl, '_blank')
  } else {
    // Fallback: search for the song on YouTube
    const searchUrl = `https://www.youtube.com/results?search_query=${encodeURIComponent(songTitle)}`
    window.open(searchUrl, '_blank')
  }
}

// Authentication Integration
function handleProfileClick() {
  const session = JSON.parse(localStorage.getItem('bossmanSession') || sessionStorage.getItem('bossmanSession') || 'null');

  if (session) {
    window.location.href = 'profile.html';
  } else {
    window.location.href = 'auth.html';
  }
}

// Update header based on authentication status
function updateHeaderAuth() {
  const session = JSON.parse(localStorage.getItem('bossmanSession') || sessionStorage.getItem('bossmanSession') || 'null');
  const loginLink = document.getElementById('loginLink');

  if (session && loginLink) {
    loginLink.innerHTML = '<i class="fas fa-sign-out-alt"></i> Logout';
    loginLink.href = '#';
    loginLink.onclick = function(e) {
      e.preventDefault();
      if (confirm('Are you sure you want to logout?')) {
        localStorage.removeItem('bossmanSession');
        sessionStorage.removeItem('bossmanSession');
        window.location.reload();
      }
    };
  }
}

// Songs Per Page Functionality
function setSongsPerPage(count, element) {
  songsPerPage = count;
  currentPage = 1; // Reset to first page

  // Update dropdown display
  document.getElementById('songsPerPageText').textContent = count;

  // Update active state in dropdown
  document.querySelectorAll('#songsPerPageDropdown a').forEach(link => {
    link.classList.remove('active');
  });
  if (element) {
    element.classList.add('active');
  }

  // Close dropdown
  document.querySelector('.songs-dropdown').classList.remove('active');

  // Chart is now handled by PHP, redirect to update page
  // const currentSongs = getCurrentFilteredSongs() || sampleSongs;
  // renderFilteredChart(currentSongs);

  // Redirect to update the page with new songs per page setting
  const currentUrl = new URL(window.location);
  currentUrl.searchParams.set('per_page', songsPerPage);
  window.location.href = currentUrl.toString();
}

// Initialize songs per page dropdown
function initializeSongsPerPageDropdown() {
  const dropdownBtn = document.getElementById('songsPerPageBtn');
  const dropdown = document.querySelector('.songs-dropdown');

  if (dropdownBtn && dropdown) {
    dropdownBtn.addEventListener('click', (e) => {
      e.preventDefault();
      dropdown.classList.toggle('active');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!dropdown.contains(e.target)) {
        dropdown.classList.remove('active');
      }
    });
  }
}
