<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$message = "";
$messageClass = "";
$user_id = $_SESSION['user_id'];

// Aktif sekmeyi URL'den alıyoruz (Yoksa varsayılan olarak my-gallery açılır)
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'my-gallery';

// 1. VERİ: Kullanıcı temel bilgileri
$user_query = "SELECT * FROM Users WHERE Id = $user_id LIMIT 1";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// 2. VERİ: Kullanıcının kendi paylaştığı resimler (My Gallery)
$my_artworks_query = "SELECT Artworks.*, Users.Username,
                      (SELECT COUNT(*) FROM Likes WHERE Likes.ArtworkId = Artworks.Id) as TotalLikes,
                      1 as UserLiked
                      FROM Artworks 
                      JOIN Users ON Artworks.UserID = Users.Id 
                      WHERE Artworks.UserID = $user_id
                      ORDER BY Artworks.CreatedAt DESC";
$my_artworks_result = mysqli_query($conn, $my_artworks_query);

// 3. VERİ: Kullanıcının beğendiği diğer resimler (Liked Arts)
$liked_artworks_query = "SELECT Artworks.*, Users.Username,
                         (SELECT COUNT(*) FROM Likes WHERE Likes.ArtworkId = Artworks.Id) as TotalLikes,
                         1 as UserLiked
                         FROM Likes 
                         JOIN Artworks ON Likes.ArtworkId = Artworks.Id
                         JOIN Users ON Artworks.UserID = Users.Id
                         WHERE Likes.UserID = $user_id
                         ORDER BY Likes.CreatedAt DESC";
$liked_artworks_result = mysqli_query($conn, $liked_artworks_query);


// 4. EYLEM: Ayarlar sekmesinden form gönderildiyse (Profil Güncelleme)
if ($_SERVER["REQUEST_METHOD"] == "POST" && $active_tab === 'settings') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $new_password = trim($_POST['password']);

    if (!empty($email)) {
        $update_query = "UPDATE Users SET Email = '$email' WHERE Id = $user_id";
        if (mysqli_query($conn, $update_query)) {
            $message = "Profile settings updated successfully!";
            $messageClass = "alert-success";
            
            if (!empty($new_password)) {
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
                mysqli_query($conn, "UPDATE Users SET PasswordHash = '$hashed_password' WHERE Id = $user_id");
                $message = "Profile settings and password updated successfully!";
            }
            // Güncel veriyi tekrar çekelim ekranda eski kalmasın
            $user_result = mysqli_query($conn, $user_query);
            $user = mysqli_fetch_assoc($user_result);
        } else {
            $message = "An error occurred during update: " . mysqli_error($conn);
            $messageClass = "alert-danger";
        }
    }
}

include 'includes/header.php';
?>

<div class="p-4 bg-white rounded shadow-sm mb-4 border-0">
    <div class="d-flex align-items-center">
        <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3 shadow-sm" style="width: 70px; height: 70px;">
            <?= strtoupper(substr($user['Username'], 0, 1)); ?>
        </div>
        <div class="ms-3">
            <h3 class="fw-bold text-dark mb-0">@<?= htmlspecialchars($user['Username']); ?></h3>
            <p class="text-muted small mb-0"><?= htmlspecialchars($user['Email']); ?> — Member Since 2026</p>
        </div>
    </div>
</div>

<ul class="nav nav-tabs border-bottom mb-4" id="profileTabs" role="tablist">
    <li class="nav-item">
        <a class="nav-link text-dark fw-semibold <?= $active_tab === 'my-gallery' ? 'active border-dark border-bottom-0' : ''; ?>" href="profile.php?tab=my-gallery">📂 My Gallery (<?= mysqli_num_rows($my_artworks_result); ?>)</a>
    </li>
    <li class="nav-item">
        <a class="nav-link text-dark fw-semibold <?= $active_tab === 'liked-arts' ? 'active border-dark border-bottom-0' : ''; ?>" href="profile.php?tab=liked-arts">❤️ Liked Arts (<?= mysqli_num_rows($liked_artworks_result); ?>)</a>
    </li>
    <li class="nav-item">
        <a class="nav-link text-dark fw-semibold <?= $active_tab === 'settings' ? 'active border-dark border-bottom-0' : ''; ?>" href="profile.php?tab=settings">⚙️ Account Settings</a>
    </li>
</ul>

<div class="tab-content">
    
    <?php if ($active_tab === 'my-gallery'): ?>
        <div class="row">
            <?php if (mysqli_num_rows($my_artworks_result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($my_artworks_result)): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm border-0 art-card bg-white" onclick="openArtworkModal(<?= $row['Id']; ?>, '<?= htmlspecialchars(addslashes($row['Title'])); ?>', '<?= htmlspecialchars($row['ImagePath']); ?>', '<?= htmlspecialchars(addslashes($row['Description'])); ?>', '<?= $row['Username']; ?>', <?= $row['TotalLikes']; ?>, <?= $row['UserLiked']; ?>)">
                            <img src="<?= htmlspecialchars($row['ImagePath']); ?>" class="card-img-top img-fluid rounded-top" style="height: 220px; object-fit: cover;">
                            <div class="card-body d-flex flex-column p-3">
                                <h5 class="card-title fw-bold text-dark mb-1"><?= htmlspecialchars($row['Title']); ?></h5>
                                <p class="text-muted small mb-2">by @<?= htmlspecialchars($row['Username']); ?></p>
                                <hr class="my-2 text-muted">
                                <div class="d-flex justify-content-between align-items-center" onclick="event.stopPropagation();">
                                    <button class="btn btn-sm btn-danger rounded-pill px-3" id="feed-like-btn-<?= $row['Id']; ?>" onclick="toggleLike(<?= $row['Id']; ?>)">
                                        ❤️ <span id="feed-like-count-<?= $row['Id']; ?>"><?= $row['TotalLikes']; ?></span> Likes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted bg-white p-4 rounded shadow-sm">You haven't shared any artwork yet. <a href="upload.php" class="text-dark fw-bold">Share your first art!</a></p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($active_tab === 'liked-arts'): ?>
        <div class="row">
            <?php if (mysqli_num_rows($liked_artworks_result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($liked_artworks_result)): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm border-0 art-card bg-white" onclick="openArtworkModal(<?= $row['Id']; ?>, '<?= htmlspecialchars(addslashes($row['Title'])); ?>', '<?= htmlspecialchars($row['ImagePath']); ?>', '<?= htmlspecialchars(addslashes($row['Description'])); ?>', '<?= $row['Username']; ?>', <?= $row['TotalLikes']; ?>, <?= $row['UserLiked']; ?>)">
                            <img src="<?= htmlspecialchars($row['ImagePath']); ?>" class="card-img-top img-fluid rounded-top" style="height: 220px; object-fit: cover;">
                            <div class="card-body d-flex flex-column p-3">
                                <h5 class="card-title fw-bold text-dark mb-1"><?= htmlspecialchars($row['Title']); ?></h5>
                                <p class="text-muted small mb-2">by @<?= htmlspecialchars($row['Username']); ?></p>
                                <hr class="my-2 text-muted">
                                <div class="d-flex justify-content-between align-items-center" onclick="event.stopPropagation();">
                                    <button class="btn btn-sm btn-danger rounded-pill px-3" id="feed-like-btn-<?= $row['Id']; ?>" onclick="toggleLike(<?= $row['Id']; ?>)">
                                        ❤️ <span id="feed-like-count-<?= $row['Id']; ?>"><?= $row['TotalLikes']; ?></span> Likes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted bg-white p-4 rounded shadow-sm">You haven't liked any artwork yet. Go to <a href="index.php" class="text-dark fw-bold">Explore</a> and spread some love!</p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($active_tab === 'settings'): ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 bg-white">
                    <div class="card-body p-4">
                        <?php if (!empty($message)): ?>
                            <div class="alert <?= $messageClass; ?>"><?= $message; ?></div>
                        <?php endif; ?>

                        <form action="profile.php?tab=settings" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary">Username (Cannot be changed)</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($user['Username']); ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['Email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary">New Password (Leave blank to keep current)</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••">
                            </div>
                            <button type="submit" class="btn btn-dark w-100 py-2 shadow-sm mt-2">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>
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
        modalLikeBtn.classList.remove('btn-outline-danger');
        modalLikeBtn.classList.add('btn-danger');
    } else {
        modalLikeBtn.classList.remove('btn-danger');
        modalLikeBtn.classList.add('btn-outline-danger');
    }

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

function toggleLike(id) {
    const formData = new FormData();
    formData.append('artwork_id', id);

    fetch('likes_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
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