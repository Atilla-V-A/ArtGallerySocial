<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php'; 
include 'includes/header.php'; 

$current_user_id = $_SESSION['user_id'];
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'newest';

if ($filter === 'popular') {
    $order_by = "TotalLikes DESC, Artworks.CreatedAt DESC";
} else {
    $order_by = "Artworks.CreatedAt DESC";
}

$query = "SELECT Artworks.*, Users.Username, 
          (SELECT COUNT(*) FROM Likes WHERE Likes.ArtworkId = Artworks.Id) as TotalLikes,
          (SELECT COUNT(*) FROM Likes WHERE Likes.ArtworkId = Artworks.Id AND Likes.UserID = $current_user_id) as UserLiked
          FROM Artworks 
          JOIN Users ON Artworks.UserID = Users.Id 
          ORDER BY $order_by";
$result = mysqli_query($conn, $query);
?>

<div class="row mb-5 align-items-center">
    <div class="col-md-7">
        <h1 class="fw-extrabold display-4 mb-2" style="
            font-weight: 900; 
            letter-spacing: -1.5px; 
            background: linear-gradient(45deg, #9d174d, #581c87, #1e3a8a); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent;
            display: inline-block;">
            Explore Arts
        </h1>
        <p class="text-muted mb-0" style="font-size: 1rem;">
            Click on any artwork to view details, like, and leave comments.
        </p>
    </div>
    
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <div class="btn-group shadow-sm rounded-pill" role="group">
            <a href="index.php?filter=newest" class="btn btn-sm <?= $filter === 'newest' ? 'btn-dark' : 'btn-outline-dark'; ?> px-4 py-2 fw-semibold">
                Newest
            </a>
            <a href="index.php?filter=popular" class="btn btn-sm <?= $filter === 'popular' ? 'btn-dark' : 'btn-outline-dark'; ?> px-4 py-2 fw-semibold">
                 Most Liked
            </a>
        </div>
    </div>
</div>

<div class="row">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 art-card bg-white" onclick="openArtworkModal(<?= $row['Id']; ?>, '<?= htmlspecialchars(addslashes($row['Title'])); ?>', '<?= htmlspecialchars($row['ImagePath']); ?>', '<?= htmlspecialchars(addslashes($row['Description'])); ?>', '<?= $row['Username']; ?>', <?= $row['TotalLikes']; ?>, <?= $row['UserLiked']; ?>)">
                    
                    <img src="<?= htmlspecialchars($row['ImagePath']); ?>" class="card-img-top img-fluid rounded-top" style="height: 380px; object-fit: cover;" alt="<?= htmlspecialchars($row['Title']); ?>">
                    
                    <div class="card-body d-flex flex-column p-3">
                        <h5 class="card-title fw-bold text-dark mb-1"><?= htmlspecialchars($row['Title']); ?></h5>
                        <p class="text-muted small mb-3">by @<?= htmlspecialchars($row['Username']); ?></p>
                        <p class="card-text text-secondary flex-grow-1 text-truncate small"><?= htmlspecialchars($row['Description']); ?></p>
                        <hr class="my-2 text-muted">
                        
                        <div class="d-flex justify-content-between align-items-center" onclick="event.stopPropagation();">
                            <button class="btn btn-sm <?= $row['UserLiked'] ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-pill px-3" id="feed-like-btn-<?= $row['Id']; ?>" onclick="toggleLike(<?= $row['Id']; ?>)">
                                ❤️ <span id="feed-like-count-<?= $row['Id']; ?>"><?= $row['TotalLikes']; ?></span> Likes
                            </button>
                            <span class="text-muted small" style="cursor:pointer;" onclick="triggerCardClick(this)">💬 Comment</span>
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
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg bg-white text-dark">
      <div class="modal-header border-bottom bg-light py-3">
        <h5 class="modal-title fw-bold fs-4" id="modalTitle">Artwork Title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="row g-0">
          <div class="col-md-7 bg-dark d-flex align-items-center justify-content-center">
            <img src="" id="modalImage" class="img-fluid w-100" style="max-height: 750px; object-fit: contain;" alt="">
          </div>
          <div class="col-md-5 d-flex flex-column bg-white border-start" style="height: 750px; max-height: 750px;">
            <div class="p-4 border-bottom bg-light">
                <span class="fw-bold fs-5 d-block text-dark mb-2" id="modalArtist">@artist</span>
                <p class="text-secondary mb-3" id="modalDescription" style="font-size: 0.95rem;">Description...</p>
                <button class="btn btn-outline-danger rounded-pill py-2 px-3 w-100 fw-bold" id="modalLikeBtn" onclick="toggleLikeFromModal()">
                    ❤️ <span id="modalLikeCount">0</span> Likes
                </button>
            </div>
            <div class="p-4 flex-grow-1 overflow-y-auto" id="commentList" style="height: 440px; background-color: #f9fafb;"></div>
            <div class="p-3 bg-white border-top mt-auto">
                <form id="commentForm" onsubmit="submitComment(event)">
                    <input type="hidden" id="modalArtworkId">
                    <div class="input-group input-group-lg">
                        <input type="text" id="commentInput" class="form-control" style="font-size: 0.95rem;" placeholder="Add a public comment..." required>
                        <button class="btn btn-dark px-4" type="submit" style="font-size: 0.95rem;">Post</button>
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
const currentUserId = <?= $current_user_id; ?>; // Aktif kullanıcı ID'sini JS'e paslıyoruz

function escapeHTML(str) {
    return str.replace(/[&<>'"]/g, 
        tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag)
    );
}

function triggerCardClick(element) { element.closest('.art-card').click(); }

function openArtworkModal(id, title, imagePath, description, artist, totalLikes, userLiked) {
    activeModalArtworkId = id;
    document.getElementById('modalArtworkId').value = id;
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalImage').src = imagePath;
    document.getElementById('modalArtist').innerText = '@' + artist;
    document.getElementById('modalDescription').innerText = description;
    
    const modalLikeBtn = document.getElementById('modalLikeBtn');
    document.getElementById('modalLikeCount').innerText = totalLikes;
    if(userLiked) {
        modalLikeBtn.classList.remove('btn-outline-danger'); modalLikeBtn.classList.add('btn-danger');
    } else {
        modalLikeBtn.classList.remove('btn-danger'); modalLikeBtn.classList.add('btn-outline-danger');
    }

    const commentList = document.getElementById('commentList');
    commentList.innerHTML = '<div class="text-center text-muted my-4">Loading comments...</div>';
    
    fetch('comments_api.php?artwork_id=' + id)
    .then(response => response.json())
    .then(data => {
        commentList.innerHTML = '';
        if(data.length === 0) {
            commentList.innerHTML = '<p class="text-muted text-center my-4" id="noCommentText">No comments yet. Share your thoughts!</p>';
        } else {
            data.forEach(comment => {
                // Eğer yorum aktif kullanıcıya aitse Edit/Delete butonlarını ekle
                let actionsHtml = '';
                if (parseInt(comment.UserID) === currentUserId) {
                    actionsHtml = `
                        <div class="mt-2 d-flex gap-2 small">
                            <span class="text-secondary" style="cursor:pointer; font-weight:600;" onclick="editComment(${comment.Id})">Edit</span>
                            <span class="text-danger" style="cursor:pointer; font-weight:600;" onclick="deleteComment(${comment.Id})">Delete</span>
                        </div>`;
                }

                commentList.innerHTML += `
                    <div class="mb-3 p-3 bg-white rounded shadow-sm border" id="comment-box-${comment.Id}">
                        <strong class="small d-block text-dark mb-1">@${escapeHTML(comment.Username)}</strong>
                        <span class="text-secondary" id="comment-text-${comment.Id}" style="font-size: 0.9rem;">${escapeHTML(comment.CommentText)}</span>
                        ${actionsHtml}
                    </div>`;
            });
        }
        commentList.scrollTop = commentList.scrollHeight;
    });

    currentModalInstance = new bootstrap.Modal(document.getElementById('artworkDetailModal'));
    currentModalInstance.show();
}

// ASENKRON YORUM SİLME FONKSİYONU
function deleteComment(commentId) {
    if (confirm('Are you sure you want to delete this comment?')) {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('comment_id', commentId);

        fetch('comments_api.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('comment-box-' + commentId).remove();
            } else { alert('Could not delete comment.'); }
        });
    }
}

// ASENKRON YORUM DÜZENLEME FONKSİYONU
function editComment(commentId) {
    const oldText = document.getElementById('comment-text-' + commentId).innerText;
    const newText = prompt('Edit your comment:', oldText);
    
    if (newText !== null && newText.trim() !== '') {
        const formData = new FormData();
        formData.append('action', 'edit');
        formData.append('comment_id', commentId);
        formData.append('comment_text', newText);

        fetch('comments_api.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('comment-text-' + commentId).innerText = data.text;
            } else { alert('Could not update comment.'); }
        });
    }
}

function toggleLike(id) {
    const formData = new FormData();
    formData.append('artwork_id', id);

    fetch('likes_api.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        const feedBtn = document.getElementById('feed-like-btn-' + id);
        const feedCount = document.getElementById('feed-like-count-' + id);
        
        if(feedBtn && feedCount) {
            feedCount.innerText = data.likes_count;
            if(data.status === 'liked') {
                feedBtn.classList.remove('btn-outline-danger'); feedBtn.classList.add('btn-danger');
            } else {
                feedBtn.classList.remove('btn-danger'); feedBtn.classList.add('btn-outline-danger');
            }
        }

        if(activeModalArtworkId === id) {
            const modalBtn = document.getElementById('modalLikeBtn');
            document.getElementById('modalLikeCount').innerText = data.likes_count;
            if(data.status === 'liked') {
                modalBtn.classList.remove('btn-outline-danger'); modalBtn.classList.add('btn-danger');
            } else {
                modalBtn.classList.remove('btn-danger'); modalBtn.classList.add('btn-outline-danger');
            }
        }
    });
}

function toggleLikeFromModal() { if(activeModalArtworkId) { toggleLike(activeModalArtworkId); } }

function submitComment(e) {
    e.preventDefault();
    const id = document.getElementById('modalArtworkId').value;
    const text = document.getElementById('commentInput').value;
    
    const formData = new FormData();
    formData.append('artwork_id', id);
    formData.append('comment_text', text);
    
    fetch('comments_api.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            const noComment = document.getElementById('noCommentText');
            if(noComment) noComment.remove();
            
            const commentList = document.getElementById('commentList');
            
            // Yeni eklenen yoruma da anında Edit ve Delete butonlarını asenkron giydiriyoruz
            commentList.innerHTML += `
                <div class="mb-3 p-3 bg-white rounded shadow-sm border" id="comment-box-${data.comment_id}">
                    <strong class="small d-block text-dark mb-1">@${escapeHTML(data.username)}</strong>
                    <span class="text-secondary" id="comment-text-${data.comment_id}" style="font-size: 0.9rem;">${escapeHTML(data.text)}</span>
                    <div class="mt-2 d-flex gap-2 small">
                        <span class="text-secondary" style="cursor:pointer; font-weight:600;" onclick="editComment(${data.comment_id})">Edit</span>
                        <span class="text-danger" style="cursor:pointer; font-weight:600;" onclick="deleteComment(${data.comment_id})">Delete</span>
                    </div>
                </div>`;
            document.getElementById('commentInput').value = '';
            commentList.scrollTop = commentList.scrollHeight;
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>