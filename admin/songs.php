<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'components/head.php'; ?>
</head>
<body>
    <?php include 'components/nav.php'; ?>

    <!-- Main Content -->
    <main class="admin-main">
        <?php include 'components/header.php'; ?>

        <!-- Songs Management Content -->
        <div class="admin-content">
            <!-- Songs Stats -->
            <div class="songs-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-music"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalSongs">0</h3>
                        <p class="stat-label">Total Songs</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="monetizableSongs">0</h3>
                        <p class="stat-label">Monetizable Songs</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-download"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalDownloads">0</h3>
                        <p class="stat-label">Total Downloads</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="monthlyDownloads">0</h3>
                        <p class="stat-label">Monthly Downloads</p>
                    </div>
                </div>
            </div>

            <!-- Songs Filters -->
            <div class="songs-filters">
                <div class="filter-group">
                    <input type="text" id="searchSongs" placeholder="Search songs..." class="search-input">
                    <i class="fas fa-search search-icon"></i>
                </div>
                <div class="filter-group">
                    <select id="genreFilter" class="filter-select">
                        <option value="">All Genres</option>
                        <option value="afrobeat">Afrobeat</option>
                        <option value="bongo">Bongo</option>
                        <option value="gengetone">Gengetone</option>
                        <option value="electronic">Electronic</option>
                        <option value="hip-hop">Hip Hop</option>
                        <option value="reggae">Reggae</option>
                    </select>
                </div>
                <div class="filter-group">
                    <select id="statusFilter" class="filter-select">
                        <option value="">All Status</option>
                        <option value="monetizable">Monetizable</option>
                        <option value="limited">Limited</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button class="btn-primary" onclick="openAddSongModal()">
                        <i class="fas fa-plus"></i>
                        Add New Song
                    </button>
                    <button class="btn-secondary" onclick="exportSongs()">
                        <i class="fas fa-download"></i>
                        Export
                    </button>
                </div>
            </div>

            <!-- Songs Table -->
            <div class="songs-table-container">
                <table class="songs-table">
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Song Details</th>
                            <th>Genre</th>
                            <th>BPM</th>
                            <th>Key</th>
                            <th>Status</th>
                            <th>Downloads</th>
                            <th>Release Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="songsTableBody">
                        <!-- Songs will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <button class="pagination-btn" id="prevPage" onclick="changePage(-1)">
                    <i class="fas fa-chevron-left"></i>
                    Previous
                </button>
                <div class="pagination-info">
                    <span id="pageInfo">Page 1 of 5</span>
                </div>
                <button class="pagination-btn" id="nextPage" onclick="changePage(1)">
                    Next
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </main>

    <!-- Add/Edit Song Modal -->
    <div class="modal-overlay" id="songModal">
        <div class="modal-container song-modal">
            <div class="modal-header">
                <h2 class="modal-title" id="songModalTitle">Add New Song</h2>
                <button class="modal-close" onclick="closeSongModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-content">
                <form class="song-form" id="songForm">
                    <div class="form-grid">
                        <!-- Cover Image Upload -->
                        <div class="form-group full-width">
                            <label>Cover Image</label>
                            <div class="image-input-options">
                                <div class="input-option-tabs">
                                    <button type="button" class="tab-btn active" onclick="switchImageInput('upload')">Upload File</button>
                                    <button type="button" class="tab-btn" onclick="switchImageInput('url')">Image URL</button>
                                </div>
                                <div class="input-option-content">
                                    <div class="file-upload-area" id="coverUploadArea">
                                        <input type="file" id="songCover" name="song_cover" accept="image/*" onchange="handleCoverUpload(this)">
                                        <div class="upload-placeholder">
                                            <i class="fas fa-image"></i>
                                            <p>Click to upload cover image</p>
                                            <span>JPEG, PNG, GIF up to 5MB</span>
                                        </div>
                                        <div class="upload-preview" id="coverPreview" style="display: none;">
                                            <img id="coverPreviewImg" src="" alt="Cover preview">
                                            <button type="button" class="remove-image" onclick="removeCoverImage()">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="url-input-area" id="coverUrlArea" style="display: none;">
                                        <input type="url" id="coverUrl" name="cover_url" placeholder="https://example.com/image.jpg" onchange="handleCoverUrl(this)">
                                        <div class="url-preview" id="coverUrlPreview" style="display: none;">
                                            <img id="coverUrlPreviewImg" src="" alt="Cover preview">
                                            <button type="button" class="remove-image" onclick="removeCoverUrl()">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Song Details -->
                        <div class="form-group">
                            <label for="songTitle">Song Title *</label>
                            <input type="text" id="songTitle" name="song_title" required>
                        </div>

                        <div class="form-group">
                            <label for="artistName">Artist Name *</label>
                            <input type="text" id="artistName" name="artist_name" required>
                        </div>

                        <div class="form-group">
                            <label for="songGenre">Genre *</label>
                            <select id="songGenre" name="song_genre" required>
                                <option value="">Select Genre</option>
                                <option value="afrobeat">Afrobeat</option>
                                <option value="bongo">Bongo</option>
                                <option value="gengetone">Gengetone</option>
                                <option value="electronic">Electronic</option>
                                <option value="hip-hop">Hip Hop</option>
                                <option value="reggae">Reggae</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="songBPM">BPM</label>
                            <input type="number" id="songBPM" name="song_bpm" min="60" max="200">
                        </div>

                        <div class="form-group">
                            <label for="songKey">Musical Key</label>
                            <select id="songKey" name="song_key">
                                <option value="">Select Key</option>
                                <option value="C">C</option>
                                <option value="C#">C#</option>
                                <option value="D">D</option>
                                <option value="D#">D#</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="F#">F#</option>
                                <option value="G">G</option>
                                <option value="G#">G#</option>
                                <option value="A">A</option>
                                <option value="A#">A#</option>
                                <option value="B">B</option>
                                <option value="Am">Am</option>
                                <option value="Bm">Bm</option>
                                <option value="Cm">Cm</option>
                                <option value="Dm">Dm</option>
                                <option value="Em">Em</option>
                                <option value="Fm">Fm</option>
                                <option value="Gm">Gm</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="youtubeUrl">YouTube URL</label>
                            <input type="url" id="youtubeUrl" name="youtube_url" placeholder="https://www.youtube.com/watch?v=...">
                        </div>

                        <div class="form-group">
                            <label for="monetizationStatus">Monetization Status *</label>
                            <select id="monetizationStatus" name="monetization_status" required>
                                <option value="monetizable">Monetizable</option>
                                <option value="limited">Limited</option>
                                <option value="blocked">Blocked</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="releaseDate">Release Date</label>
                            <input type="date" id="releaseDate" name="release_date">
                        </div>

                        <!-- Download Files -->
                        <div class="form-group full-width">
                            <label>Download Files</label>
                            <div class="download-files-grid">
                                <!-- Acapella Version -->
                                <div class="download-file-group">
                                    <label>Acapella Version</label>
                                    <div class="audio-input-options">
                                        <div class="audio-input-tabs">
                                            <button type="button" class="audio-tab-btn active" onclick="switchAudioInput('acapella', 'upload')">Upload</button>
                                            <button type="button" class="audio-tab-btn" onclick="switchAudioInput('acapella', 'url')">URL</button>
                                        </div>
                                        <div class="audio-upload-area" id="acapellaUploadArea">
                                            <input type="file" id="acapellaFile" name="acapella_file" accept="audio/*" onchange="handleAudioUpload(this, 'acapella')">
                                            <div class="file-info" id="acapellaInfo"></div>
                                        </div>
                                        <div class="audio-url-area" id="acapellaUrlArea" style="display: none;">
                                            <input type="url" id="acapellaUrl" name="acapella_url" placeholder="https://example.com/acapella.mp3" onchange="handleAudioUrl(this, 'acapella')">
                                            <div class="url-info" id="acapellaUrlInfo"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Instrumental Version -->
                                <div class="download-file-group">
                                    <label>Instrumental Version</label>
                                    <div class="audio-input-options">
                                        <div class="audio-input-tabs">
                                            <button type="button" class="audio-tab-btn active" onclick="switchAudioInput('instrumental', 'upload')">Upload</button>
                                            <button type="button" class="audio-tab-btn" onclick="switchAudioInput('instrumental', 'url')">URL</button>
                                        </div>
                                        <div class="audio-upload-area" id="instrumentalUploadArea">
                                            <input type="file" id="instrumentalFile" name="instrumental_file" accept="audio/*" onchange="handleAudioUpload(this, 'instrumental')">
                                            <div class="file-info" id="instrumentalInfo"></div>
                                        </div>
                                        <div class="audio-url-area" id="instrumentalUrlArea" style="display: none;">
                                            <input type="url" id="instrumentalUrl" name="instrumental_url" placeholder="https://example.com/instrumental.mp3" onchange="handleAudioUrl(this, 'instrumental')">
                                            <div class="url-info" id="instrumentalUrlInfo"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Extended Version -->
                                <div class="download-file-group">
                                    <label>Extended Version</label>
                                    <div class="audio-input-options">
                                        <div class="audio-input-tabs">
                                            <button type="button" class="audio-tab-btn active" onclick="switchAudioInput('extended', 'upload')">Upload</button>
                                            <button type="button" class="audio-tab-btn" onclick="switchAudioInput('extended', 'url')">URL</button>
                                        </div>
                                        <div class="audio-upload-area" id="extendedUploadArea">
                                            <input type="file" id="extendedFile" name="extended_file" accept="audio/*" onchange="handleAudioUpload(this, 'extended')">
                                            <div class="file-info" id="extendedInfo"></div>
                                        </div>
                                        <div class="audio-url-area" id="extendedUrlArea" style="display: none;">
                                            <input type="url" id="extendedUrl" name="extended_url" placeholder="https://example.com/extended.mp3" onchange="handleAudioUrl(this, 'extended')">
                                            <div class="url-info" id="extendedUrlInfo"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-secondary" onclick="closeSongModal()">Cancel</button>
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i>
                            Save Song
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>
    
    <script src="admin.js"></script>
    <script src="songs.js"></script>
</body>
</html>
