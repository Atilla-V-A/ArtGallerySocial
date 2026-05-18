<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php'; 
include 'includes/header.php'; 

$current_user_id = $_SESSION['user_id'];

// SQL: Resimleri, sahiplerini ve toplam beğeni sayılarını çeken gelişmiş sorgu
$query = "SELECT Artworks.*, Users.Username, 
          (SELECT COUNT(*) FROM Likes WHERE Likes.ArtworkId = Artworks.Id) as TotalLikes,
          (SELECT COUNT(*) FROM Likes WHERE Likes.ArtworkId = Artworks.Id AND Likes.UserID = $current_user_id) as UserLiked
          FROM Artworks 
          JOIN Users ON Artworks.UserID = Users.Id 
          ORDER BY Artworks.CreatedAt DESC";
$result = mysqli_query($conn, $query);
?>

<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold text-dark">🎨 Explore Art</h2>
        <p class="text-muted">Click on any artwork to view details, like, and leave comments.</p>
    </div>
</div>

<div class="row">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 art-card bg-white" onclick="openArtworkModal(<?= $row['Id']; ?>, '<?= htmlspecialchars(addslashes($row['Title'])); ?>', '<?= htmlspecialchars($row['ImagePath']); ?>', '<?= htmlspecialchars(addslashes($row['Description'])); ?>', '<?= $row['Username']; ?>', <?= $row['TotalLikes']; ?>, <?= $row['UserLiked']; ?>)">
                    
                    <img src="<?= htmlspecialchars($row['ImagePath']); ?>" class="card-img-top img-fluid rounded-top" style="height: 250px; object-fit: cover;" alt="<?= htmlspecialchars($row['Title']); ?>">
                    
                    <div class="card-body d-flex flex-column p-3">
                        <h5 class="card-title fw-bold text-dark mb-1"><?= htmlspecialchars($row['Title']); ?></h5>
                        <p class="text-muted small mb-3">by @<?= htmlspecialchars($row['Username']); ?></p>
                        
                        <p class="card-text text-secondary flex-grow-1 text-truncate small">
                            <?= htmlspecialchars($row['Description']); ?>
                        </p>
                        
                        <hr class="my-2 text-muted">
                        
                        <div class="d-flex justify-content-between align-items-center" onclick="event.stopPropagation();">
                            <button class="btn btn-sm <?= $row['UserLiked'] ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-pill px-3" id="feed-like-btn-<?= $row['Id']; ?>" onclick="toggleLike(<?= $row['Id']; ?>)">
                                ❤️ <span id="feed-like-count-<?= $row['Id']; ?>"><?= $row['TotalLikes']; ?></span> Likes
                            </button>
                            <span class="text-muted muted-hover container-click small" style="cursor:pointer;" onclick="triggerCardClick(this)">💬 Comment</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <div class="p-4 bg-white rounded shadow-sm text-muted">No artworks shared yet.</div>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="artworkDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg bg-white text-dark">
      <div class="modal-header border-bottom bg-light">
        <h5 class="modal-title fw-bold" id="modalTitle">Artwork Title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="row g-0">
          <div class="col-md-7 bg-dark d-flex align-items-center justify-content-center">
            <img src="" id="modalImage" class="img-fluid w-100" style="max-height: 500px; object-fit: contain;" alt="">
          </div>
          <div class="col-md-5 d-flex flex-column bg-white border-start" style="max-height: 500px;">
            <div class="p-3 border-bottom bg-light">
                <span class="fw-bold d-block text-dark mb-1" id="modalArtist">@artist</span>
                <p class="text-secondary small mb-3" id="modalDescription">Description...</p>
                
                <button class="btn btn-sm btn-outline-danger rounded-pill px-3 w-100" id="modalLikeBtn" onclick="toggleLikeFromModal()">
                    ❤️ <span id="modalLikeCount">0</span> Likes
                </button>
            </div>
            
            <div class="p-3 flex-grow-1 overflow-y-auto" id="commentList" style="height: 220px; background-color: #f9fafb;">
                </div>
            
            <div class="p-3 bg-white border-top mt-auto">
                <form id="commentForm" onsubmit="submitComment(event)">
                    <input type="hidden" id="modalArtworkId">
                    <div class="input-group input-group-sm">
                        <input type="text" id="commentInput" class="form-control" placeholder="Add a comment..." required>
                        <button class="btn btn-dark" type="submit">Post</button>
                    </div>
                </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let activeModalArtworkId = null;
let currentModalInstance = null;

function triggerCardClick(element) {
    element.closest('.art-card').click();
}

function openArtworkModal(id, title, imagePath, description, artist, totalLikes, userLiked) {
    activeModalArtworkId = id;
    document.getElementById('modalArtworkId').value = id;
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalImage').src = imagePath;
    document.getElementById('modalArtist').innerText = '@' + artist;
    document.getElementById('modalDescription').innerText = description;
    
    // Modal içindeki Like butonunu güncelleme
    const modalLikeBtn = document.getElementById('modalLikeBtn');
    document.getElementById('modalLikeCount').innerText = totalLikes;
    if(userLiked) {
        modalLikeBtn.classList.remove('btn-outline-danger');
        modalLikeBtn.classList.add('btn-danger');
    } else {
        modalLikeBtn.classList.remove('btn-danger');
        modalLikeBtn.classList.add('btn-outline-danger');
    }

    // Yorumları Getir
    const commentList = document.getElementById('commentList');
    commentList.innerHTML = '<div class="text-center text-muted my-3 small">Loading comments...</div>';
    
    fetch('comments_api.php?artwork_id=' + id)
    .then(response => response.json())
    .then(data => {
        commentList.innerHTML = '';
        if(data.length === 0) {
            commentList.innerHTML = '<p class="text-muted small text-center my-3" id="noCommentText">No comments yet.</p>';
        } else {
            data.forEach(comment => {
                commentList.innerHTML += `
                    <div class="mb-2 p-2 bg-light rounded border-0 shadow-sm">
                        <strong class="small d-block text-dark">@${comment.Username}</strong>
                        <span class="small text-secondary">${comment.CommentText}</span>
                    </div>`;
            });
        }
        commentList.scrollTop = commentList.scrollHeight;
    });

    currentModalInstance = new bootstrap.Modal(document.getElementById('artworkDetailModal'));
    currentModalInstance.show();
}

// Global Beğeni Fonksiyonu (Hem ana sayfadan hem modal içinden tetiklenebilir)
function toggleLike(id) {
    const formData = new FormData();
    formData.append('artwork_id', id);

    fetch('likes_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // 1. Ana sayfadaki (Feed) buton ve sayıyı güncelle
        const feedBtn = document.getElementById('feed-like-btn-' + id);
        const feedCount = document.getElementById('feed-like-count-' + id);
        
        if(feedBtn && feedCount) {
            feedCount.innerText = data.likes_count;
            if(data.status === 'liked') {
                feedBtn.classList.remove('btn-outline-danger');
                feedBtn.classList.add('btn-danger');
            } else {
                feedBtn.classList.remove('btn-danger');
                feedBtn.classList.add('btn-outline-danger');
            }
        }

        // 2. Eğer modal şu an açıksa ve işlem yapılan resim modalın resmiyse, modalı da güncelle
        if(activeModalArtworkId === id) {
            const modalBtn = document.getElementById('modalLikeBtn');
            document.getElementById('modalLikeCount').innerText = data.likes_count;
            if(data.status === 'liked') {
                modalBtn.classList.remove('btn-outline-danger');
                modalBtn.classList.add('btn-danger');
            } else {
                modalBtn.classList.remove('btn-danger');
                modalBtn.classList.add('btn-outline-danger');
            }
        }
    });
}

function toggleLikeFromModal() {
    if(activeModalArtworkId) {
        toggleLike(activeModalArtworkId);
    }
}

function submitComment(e) {
    e.preventDefault();
    const id = document.getElementById('modalArtworkId').value;
    const text = document.getElementById('commentInput').value;
    
    const formData = new FormData();
    formData.append('artwork_id', id);
    formData.append('comment_text', text);
    
    fetch('comments_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            const noComment = document.getElementById('noCommentText');
            if(noComment) noComment.remove();
            
            const commentList = document.getElementById('commentList');
            commentList.innerHTML += `
                <div class="mb-2 p-2 bg-light rounded border-0 shadow-sm">
                    <strong class="small d-block text-dark">@${data.username}</strong>
                    <span class="small text-secondary">${data.text}</span>
                </div>`;
            document.getElementById('commentInput').value = '';
            commentList.scrollTop = commentList.scrollHeight;
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>