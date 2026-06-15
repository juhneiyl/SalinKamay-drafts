<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);
$role = isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : "Learner";
include("config.php");

$fullname = $username; 
$profile_pic = "";     
$cover_photo = "";   
$bio = "No bio added yet.";
$category = "Hearing";  

$profile_query = "SELECT * FROM user_profiles WHERE username = '" . mysqli_real_escape_string($db, $username) . "'";
$profile_result = mysqli_query($db, $profile_query);

if ($profile_result && mysqli_num_rows($profile_result) > 0) {
    $profile_row = mysqli_fetch_assoc($profile_result);
    $fullname = htmlspecialchars($profile_row['fullname']);
    $bio = htmlspecialchars($profile_row['bio']);
    $category = htmlspecialchars($profile_row['category']);
    $profile_pic = $profile_row['profile_pic'];
    $cover_photo = $profile_row['cover_photo']; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalinKamay</title>
    <link rel="stylesheet" href="indexdesign.css">
</head>
<body>

<div id="toastWarningDialog" class="coz-edit-modal-backdrop" style="display: none; z-index: 10000;">
    <div class="coz-edit-modal" style="max-width: 380px; text-align: center;">
        <h3 style="color: var(--primary-yellow); margin-bottom: 10px;">Notice</h3>
        <p id="toastWarningMessage" style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 20px;">Please enter some text or select an image!</p>
        <button class="coz-edit-btn-save" onclick="closeToastWarning()" style="padding: 6px 20px; float: none; display: inline-block;">OK</button>
    </div>
</div>

<header class="coz-header">
    <div class="coz-header-left">
        <a href="index.php" class="coz-brand">
            Salin<span>Kamay</span>
        </a>
        <div class="coz-search-bar">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" placeholder="Search...">
        </div>
    </div>

    <div class="coz-header-center">
        <div class="coz-nav-tab active" title="Home Feed">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
        </div>
        <div class="coz-nav-tab" title="Explore Channels">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
            </svg>
        </div>
        <div class="coz-nav-tab" title="Direct Message">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
        </div>
        <div class="coz-nav-tab" title="Notifications">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
        </div>
        <div class="coz-nav-tab" title="User Groups">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
        </div>
    </div>

    <div class="coz-header-right">
        <a href="profile.php" class="coz-user-badge">
            <div class="avatar">
                <?php if (!empty($profile_pic)): ?>
                    <img src="<?php echo $profile_pic; ?>" alt="Avatar">
                <?php else: ?>
                    <?php echo strtoupper(substr($username, 0, 2)); ?>
                <?php endif; ?>
            </div>
            <span class="name"><?php echo $fullname; ?></span>
        </a>
        <a href="logout.php" class="switch-btn">Logout</a>
    </div>
</header>

<div id="editPostModal" class="coz-edit-modal-backdrop" style="display: none;">
    <div class="coz-edit-modal">
        <h3>Edit Post</h3>
        <textarea id="editPostTextArea" rows="4"></textarea>
        <div class="coz-edit-modal-actions">
            <button class="coz-edit-btn-cancel" onclick="closeEditModal()">Cancel</button>
            <button class="coz-edit-btn-save" onclick="savePostEdit()">Save Changes</button>
        </div>
    </div>
</div>

<div class="coz-grid">

    <aside class="left-column">
        <div class="profile-summary-card">
            <div class="profile-cover">
                <?php if (!empty($cover_photo)): ?>
                    <img src="<?php echo $cover_photo; ?>" alt="Cover">
                <?php endif; ?>
            </div>
            
            <div class="profile-avatar-overlap">
                <div class="profile-avatar-inner">
                    <?php if (!empty($profile_pic)): ?>
                        <img src="<?php echo $profile_pic; ?>" alt="Avatar">
                    <?php else: ?>
                        <?php echo strtoupper(substr($username, 0, 2)); ?>
                    <?php endif; ?>
                </div>
            </div>

            <h3><?php echo $fullname; ?></h3>
            <span class="handle">@<?php echo strtolower($username); ?>_</span>

            <div class="stats-row">
                <div class="stat-item">
                    <span class="stat-val" id="profilePostCount">0</span>
                    <span class="stat-lbl">Post</span>
                </div>
                <div class="stat-item">
                    <span class="stat-val" id="profileFollowersCount">0</span>
                    <span class="stat-lbl">Followers</span>
                </div>
                <div class="stat-item">
                    <span class="stat-val" id="profileFollowingCount">0</span>
                    <span class="stat-lbl">Following</span>
                </div>
            </div>

            <a href="profile.php" class="my-profile-btn">My Profile</a>
        </div>

        <div class="shortcuts-card">
            <div class="card-header-row">
                <span class="card-title">Your shortcuts</span>
                <a href="#" class="card-action-link">See all</a>
            </div>

            <a href="#" class="shortcut-item">
                <div class="shortcut-icon" style="background-color: rgba(250, 204, 21, 0.15);">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#facc15" stroke-width="2.5">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <span class="shortcut-name">Introductory Filipino Sign</span>
            </a>

            <a href="#" class="shortcut-item">
                <div class="shortcut-icon" style="background-color: rgba(14, 165, 233, 0.15);">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0ea5e9" stroke-width="2.5">
                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polygon points="2 17 12 22 22 17"></polygon><polygon points="2 12 17 22 12"></polygon>
                    </svg>
                </div>
                <span class="shortcut-name">Intermediate FSL Grammar</span>
            </a>

            <a href="#" class="shortcut-item">
                <div class="shortcut-icon" style="background-color: rgba(168, 85, 247, 0.15);">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#a855f7" stroke-width="2.5">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <span class="shortcut-name">Deaf Community Outreach</span>
            </a>

            <a href="#" class="shortcut-item">
                <div class="shortcut-icon" style="background-color: rgba(34, 197, 94, 0.15);">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#22c55e" stroke-width="2.5">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                </div>
                <span class="shortcut-name">Sign Language Interpreters</span>
            </a>
        </div>
    </aside>

    <main class="center-column">
        <div class="coz-composer">
            <div class="composer-row-top">
                <div class="composer-avatar">
                    <?php if (!empty($profile_pic)): ?>
                        <img src="<?php echo $profile_pic; ?>" alt="Avatar">
                    <?php else: ?>
                        <?php echo strtoupper(substr($username, 0, 2)); ?>
                    <?php endif; ?>
                </div>
                <textarea class="composer-input-field" id="composerInputText" placeholder="Share a gesture update or post something, <?php echo $username; ?>..." rows="1"></textarea>
            </div>

            <div class="composer-preview-wrap" id="composerImgPreviewContainer" style="display: none;">
                <button class="composer-preview-remove" onclick="removeAttachedImage()">×</button>
                <img id="composerAttachedImg" src="" alt="Selected Preview">
            </div>

            <div class="composer-actions-row">
                <div class="composer-media-options">
                    <div class="media-opt" onclick="triggerImageFilePicker()">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                        <span>Image</span>
                    </div>
                    <input type="file" id="postImageFilePicker" accept="image/*" style="display: none;" onchange="handleImageSelection(this)">

                    <div class="media-opt">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                        </svg>
                        <span>Video</span>
                    </div>
                    <div class="media-opt">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg>
                        <span>Poll</span>
                    </div>
                </div>

                <button class="composer-submit-btn" onclick="createNewPost()">Post</button>
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; padding:0 10px; margin-top:-10px;">
            <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700;">
                Sort by : <span style="color:var(--primary-yellow); cursor:pointer;">Recent ▾</span>
            </div>
        </div>

        <div id="postsFeedContainer"></div>
    </main>

    <aside class="right-column">
        <div class="coz-widget-card">
            <div class="card-header-row">
                <span class="card-title">Activity</span>
                <a href="#" class="card-action-link">See all</a>
            </div>

            <div class="activity-list">
            <div class="activity-row">
                <div class="activity-avatar" style="border: 1px solid rgba(250,204,21,0.3); overflow: hidden; padding: 0;">
                    <img src="cat.jpg" alt="Cat" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                </div>
                <div class="activity-info">
                    <p>Welcome to <strong>SalinKamay</strong>, explore the website for you to wave your hand to the world.</p>
                    <span>Just now</span>
                </div>
            </div>
        </div>
        </div>

        <div class="coz-widget-card">
            <div class="card-header-row">
                <span class="card-title">Suggested For you</span>
                <a href="#" class="card-action-link">See all</a>
            </div>

            <div class="suggested-list">
                <div class="suggested-row">
                    <div class="suggested-avatar" style="border: 1.5px solid var(--border-color);">
                        <img src="hong.jpg" alt="Hong Pichetpong">
                    </div>
                    <div class="suggested-info">
                        <h5>Hong Pichetpong</h5>
                        <span>FSL Learner</span>
                    </div>
                    <button class="suggested-follow-btn" onclick="toggleFollow(this)">Follow</button>
                </div>

                <div class="suggested-row">
                    <div class="suggested-avatar" style="border: 1.5px solid var(--border-color);">
                        <img src="thai.jpg" alt="Thai Chayanon">
                    </div>
                    <div class="suggested-info">
                        <h5>Thai Chayanon</h5>
                        <span>Deaf Community Advocate</span>
                    </div>
                    <button class="suggested-follow-btn" onclick="toggleFollow(this)">Follow</button>
                </div>

                <div class="suggested-row">
                    <div class="suggested-avatar" style="border: 1.5px solid var(--border-color);">
                        <img src="alex.jpg" alt="Alexander Buckland">
                    </div>
                    <div class="suggested-info">
                        <h5>Alexander Buckland</h5>
                        <span>FSL Interpreter</span>
                    </div>
                    <button class="suggested-follow-btn" onclick="toggleFollow(this)">Follow</button>
                </div>

                <div class="suggested-row">
                    <div class="suggested-avatar" style="border: 1.5px solid var(--border-color);">
                        <img src="nex.jpg" alt="Nex Nattakit">
                    </div>
                    <div class="suggested-info">
                        <h5>Nex Nattakit</h5>
                        <span>Student Ally</span>
                    </div>
                    <button class="suggested-follow-btn" onclick="toggleFollow(this)">Follow</button>
                </div>
            </div>
        </div>
    </aside>

</div>

<script>
    const activeUsername = <?php echo json_encode($username); ?>;
    const activeFullname = <?php echo json_encode($fullname); ?>;
    const activeProfilePic = <?php echo json_encode($profile_pic); ?>;

    let attachedPostImageBase64 = "";
    let editingPostId = null;
    let currentFollowingCount = 0;

    let postsData = [];

    const recommendedPosts = [
        {
            id: "rec_1",
            username: "Janelle Barrera",
            authorName: "Janelle Barrera",
            authorAvatar: "emii.jpg",
            authorInitials: "JB",
            timeAgo: "2 hours ago",
            content: "I just watched <strong> Moonlight Chicken </strong> and it was so heartwarming! The way they portrayed the bond between the characters through sign language was beautiful. Highly recommend for anyone looking for a touching story and great sign language representation!",
            bodyText: "",
            tags: "#art #aesthetics #FSLcommunity #practice #learning",
            mediaType: "custom_image",
            image_url: "gff.jpg",
            reacts: 320,
            hasReacted: false,
            isRecommended: true,
            isOwnPost: false,
            comments: [
                {
                    authorName: "Thai Chayanon",
                    authorAvatar: "thai.jpg",
                    commentText: "Wow! So cute. Can you try Because of You, I Shine?"
                }
            ]
        },
            {
        id: "rec_2",
        username: "Klao Phob",
        authorName: "Klao Phob",
        authorAvatar: "netjj.jpg",
        authorInitials: "KP",
        timeAgo: "400 years ago",
        content: "Episode 12 of Love Upon a Time has ended. We wanted to say Thank You to everyone, we also learned FSL with this website to show our love and appreciation through this language 🤍",
        bodyText: "",
        tags: "#LoveUponATime #DomundiTV #FSLlearning #ThankYou",
        mediaType: "custom_image",
        image_url: "thanku.jpg",
        reacts: 1445,
        hasReacted: false,
        isRecommended: true,
        isOwnPost: false,
        comments: []
    },
    {
        id: "rec_3",
        username: "Aa Ashirakorn",
        authorName: "Aa Ashirakorn",
        authorAvatar: "aa.jpg",
        authorInitials: "AA",
        timeAgo: "2 hours ago",
        content: "omg, this gotta be my fav kdrama series. because of this, i am now motivated to learn sign language.",
        bodyText: "",
        tags: "#twinklingwatermelon #fyp",
        mediaType: "custom_image",
        image_url: "tw.jpg",
        reacts: 67,
        hasReacted: false,
        isRecommended: true,
        isOwnPost: false,
        comments: [
            {
                authorName: "Nex Nattakit",
                authorAvatar: "nex.jpg",
                commentText: "true, super ganda, ang cute pa kainez!"
            }
            ]
        }
    ];

    // load post
    window.onload = loadPosts;

    function showToastWarning(message) {
        document.getElementById('toastWarningMessage').innerText = message;
        document.getElementById('toastWarningDialog').style.display = 'flex';
    }

    function closeToastWarning() {
        document.getElementById('toastWarningDialog').style.display = 'none';
    }

    function toggleFollow(btn) {
        const countEl = document.getElementById('profileFollowingCount');
        if (btn.classList.contains('followed')) {
            btn.classList.remove('followed');
            btn.innerHTML = 'Follow';
            currentFollowingCount = Math.max(0, currentFollowingCount - 1);
        } else {
            btn.classList.add('followed');
            btn.innerHTML = 'Following';
            currentFollowingCount++;
        }
        countEl.innerText = currentFollowingCount;
    }

    function triggerImageFilePicker() {
        document.getElementById('postImageFilePicker').click();
    }

    function handleImageSelection(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                attachedPostImageBase64 = e.target.result;
                document.getElementById('composerAttachedImg').src = attachedPostImageBase64;
                document.getElementById('composerImgPreviewContainer').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }

    function removeAttachedImage() {
        attachedPostImageBase64 = "";
        document.getElementById('postImageFilePicker').value = "";
        document.getElementById('composerAttachedImg').src = "";
        document.getElementById('composerImgPreviewContainer').style.display = 'none';
    }

    // new post
    async function createNewPost() {
        const inputText = document.getElementById('composerInputText').value.trim();

        if (!inputText && !attachedPostImageBase64) {
            showToastWarning("Please type a message or select an image to post!");
            return;
        }

        const formData = new FormData();
        formData.append('content', inputText);
        formData.append('image_url', attachedPostImageBase64);

        const response = await fetch('create_post.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.text();
        console.log('Create post result:', result);

        document.getElementById('composerInputText').value = "";
        removeAttachedImage();

        loadPosts();
    }

    // delete post
    async function deletePost(postId) {
        if (!confirm("Delete this post?")) 
            return;
        const formData = new FormData();
        formData.append('id', postId);

        const res = await fetch('delete_post.php', { 
            method: 'POST', body: formData 
        });
        const result = await res.text();
        console.log('Delete result:', result);
        loadPosts();
    }

        function triggerEditPost(postId) {
        editingPostId = postId;
        const post = postsData.find(p => String(p.id) === String(postId));
        document.getElementById('editPostTextArea').value = post ? post.content : "";
        document.getElementById('editPostModal').style.display = 'flex';
    }

    function closeEditModal() {
        editingPostId = null;
        document.getElementById('editPostModal').style.display = 'none';
    }

    // update post
    async function savePostEdit() {
        const newText = document.getElementById('editPostTextArea').value.trim();

        if (!newText) {
            showToastWarning("Post text cannot be empty!");
            return;
        }

        const formData = new FormData();
        formData.append('id', editingPostId);
        formData.append('content', newText);

        await fetch('update_post.php', {
            method: 'POST',
            body: formData
        });

        closeEditModal();
        loadPosts();
    }

    function toggleReact(postId) {
    let post = postsData.find(p => String(p.id) === String(postId));
    if (!post) post = recommendedPosts.find(p => String(p.id) === String(postId));

    if (post) {
        post.hasReacted = !post.hasReacted;
        post.reacts += post.hasReacted ? 1 : -1;

        const reactCountEl = document.getElementById(`reactCount-${postId}`);
        const reactBtn = reactCountEl ? reactCountEl.closest('button') : null;
        if (reactCountEl) reactCountEl.innerText = post.reacts;
        if (reactBtn) reactBtn.classList.toggle('active', post.hasReacted);
    }
}

    function submitComment(e, postId) {
    e.preventDefault();
    const inputField = document.getElementById(`commentInput-${postId}`);
    const text = inputField.value.trim();
    if (!text) return;

    let post = postsData.find(p => String(p.id) === String(postId));
    if (!post) post = recommendedPosts.find(p => String(p.id) === String(postId));

    if (post) {
        const newComment = {
            authorName: activeFullname,
            authorAvatar: activeProfilePic,
            authorInitials: activeUsername.substring(0, 2).toUpperCase(),
            commentText: text
        };
        post.comments.push(newComment);
        inputField.value = "";

        const drawer = document.getElementById(`commentsDrawer-${postId}`);
        if (drawer) {
            let commAvatar = activeProfilePic && activeProfilePic.trim() !== ""
                ? `<div class="comment-avatar"><img src="${activeProfilePic}" alt="Avatar"></div>`
                : `<div class="comment-avatar">${activeUsername.substring(0, 2).toUpperCase()}</div>`;

            const bubble = document.createElement('div');
            bubble.className = 'coz-comment-bubble';
            bubble.innerHTML = `
                ${commAvatar}
                <div class="comment-content-wrap">
                    <div class="comment-author-name">${activeFullname}</div>
                    <div class="comment-text-content">${text}</div>
                </div>
            `;
            drawer.appendChild(bubble);
        }
    }
}

    async function loadPosts() {
        try {
            const response = await fetch('fetch_posts.php');
            const text = await response.text();

            let dbPosts = [];
            try {
                dbPosts = JSON.parse(text);
            } catch(e) {
                console.error('JSON broken, raw response:', text.substring(0, 500));
                dbPosts = []; 
            }

            postsData = dbPosts.map(post => ({
                ...post,
                id: post.id,
                authorName: post.username,
                authorInitials: post.username.substring(0, 2).toUpperCase(),
                authorAvatar: post.profile_pic || "",
                timeAgo: "Just now",
                reacts: 0,
                hasReacted: false,
                comments: [],
                isOwnPost: (post.username === activeUsername),
                isRecommended: false,
                tags: post.tags || ""
            }));

            renderFeed();

        } catch(err) {
            console.error('loadPosts failed:', err);
            postsData = [];
            renderFeed(); 
        }
    }

    function renderFeed() {
        const feed = document.getElementById('postsFeedContainer');
        feed.innerHTML = "";

        const myPostCount = postsData.filter(p => p.username === activeUsername).length;
        document.getElementById('profilePostCount').innerText = myPostCount;

        postsData.forEach(post => renderSinglePost(post, feed));

        const divider = document.createElement('div');
        divider.style.cssText = 'text-align:center;color:gray;margin:20px 0;font-size:0.8rem;';
        divider.innerText = '— Recommended Posts —';
        feed.appendChild(divider);

        recommendedPosts.forEach(post => renderSinglePost(post, feed));

        const placeholderCard = document.createElement('div');
        placeholderCard.style.cssText = 'text-align:center;padding:20px 10px;color:#737373;font-size:0.85rem;margin-bottom:24px;';
        placeholderCard.innerText = "Add more friends from your recommended suggested list to explore more daily practice updates!";
        feed.appendChild(placeholderCard);
    }

    function renderSinglePost(post, parentContainer) {
        let avatarHTML = `<div class="post-author-avatar">${post.authorInitials}</div>`;
        if (post.authorAvatar && post.authorAvatar.trim() !== "") {
            avatarHTML = `<div class="post-author-avatar"><img src="${post.authorAvatar}" alt="Avatar"></div>`;
        }

        let optionsHTML = "";
        if (post.isOwnPost) {
            optionsHTML = `
                <div class="post-options-dropdown">
                    <button class="post-btn-action" onclick="triggerEditPost('${post.id}')">Edit</button>
                    <button class="post-btn-action" onclick="deletePost('${post.id}')" style="color: #ef4444;">Delete</button>
                </div>
            `;
        }

        let mediaHTML = "";
        if (post.mediaType === 'svg_hand') {
            mediaHTML = `
            <div class="post-media-box">
                <svg viewBox="0 0 600 350" width="100%" height="100%">
                    <defs>
                        <linearGradient id="artGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#18181b" />
                            <stop offset="100%" stop-color="#27272a" />
                        </linearGradient>
                    </defs>
                    <rect width="600" height="350" fill="url(#artGrad)" />
                    <circle cx="300" cy="175" r="90" fill="none" stroke="rgba(250, 204, 21, 0.15)" stroke-width="2" />
                    <g transform="translate(260, 110)" stroke="#facc15" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20,110 C15,90 10,75 10,50 C10,40 18,35 22,45 C25,50 30,70 30,70" />
                        <path d="M30,70 C30,45 35,30 40,30 C45,30 48,38 48,50 C48,60 48,80 48,80" />
                    </g>
                    <text x="30" y="315" fill="#ffffff" font-weight="800" font-size="16">FSL Gesture Showcase</text>
                </svg>
            </div>`;
        } else if (post.mediaType === 'svg_abstract') {
            mediaHTML = `
            <div class="post-media-box">
                <svg viewBox="0 0 600 350" width="100%" height="100%">
                    <rect width="600" height="350" fill="#18181b" />
                    <path d="M100,100 C200,200 400,50 500,200" stroke="rgba(250,204,21,0.2)" stroke-width="4" fill="none" stroke-dasharray="10 5" />
                    <text x="300" y="175" fill="#ffffff" font-weight="800" font-size="18" text-anchor="middle">"COMMUNICATION BEYOND WORDS"</text>
                </svg>
            </div>`;
        } else if (post.image_url && post.image_url.trim() !== "") {
            mediaHTML = `
            <div class="post-media-box">
                <img src="${post.image_url}" alt="Posted Media Image" style="width:100%;height:auto;border-radius:8px;">
            </div>`;
        }

        let commentsHTML = "";
        (post.comments || []).forEach(comment => {
            let commAvatar = `<div class="comment-avatar">${comment.authorInitials || 'SK'}</div>`;
            if (comment.authorAvatar && comment.authorAvatar.trim() !== "") {
                commAvatar = `<div class="comment-avatar"><img src="${comment.authorAvatar}" alt="Avatar"></div>`;
            }
            commentsHTML += `
            <div class="coz-comment-bubble">
                ${commAvatar}
                <div class="comment-content-wrap">
                    <div class="comment-author-name">${comment.authorName}</div>
                    <div class="comment-text-content">${comment.commentText}</div>
                </div>
            </div>`;
        });

        let activeUserCommAvatar = `<div>${activeUsername.substring(0, 2).toUpperCase()}</div>`;
        if (activeProfilePic && activeProfilePic.trim() !== "") {
            activeUserCommAvatar = `<img src="${activeProfilePic}" alt="Avatar">`;
        }

        const postCard = document.createElement('article');
        postCard.className = 'coz-post-card';
        postCard.setAttribute('data-post-id', post.id);
        postCard.style.marginBottom = '24px';
        postCard.innerHTML = `
            <div class="post-card-header">
                <div class="post-author-block">
                    ${avatarHTML}
                    <div class="post-author-meta">
                        <div style="display:flex;align-items:center;gap:6px;">
                            <h4 style="margin:0;">${post.username || post.authorName}</h4>
                            ${post.isRecommended ? '<span class="recommended-badge">Recommended</span>' : ''}
                        </div>
            <span style="font-size:0.7rem;color:var(--text-muted);margin-top:3px;display:block;">${post.timeAgo}</span>                    
            </div>
                </div>
                ${optionsHTML}
            </div>

            <div class="post-body-text">
                <p>${post.content || post.bodyText}</p>
                <div class="tags">${post.tags || ""}</div>
            </div>

            ${mediaHTML}

            <div class="post-card-footer">
                <div class="engagement-stats">
                    <button class="engagement-item ${post.hasReacted ? 'active' : ''}" onclick="toggleReact('${post.id}')">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        <span id="reactCount-${post.id}">${post.reacts}</span>
                    </button>
                    <button class="engagement-item" onclick="document.getElementById('commentInput-${post.id}').focus()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 3H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h3v2c0 .36.19.69.51.87a1 1 0 0 0 1-.01L13.27 19h6.72c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2Zm0 14h-7c-.18 0-.36.05-.51.14L9 19.23V18c0-.55-.45-1-1-1H4V5h16z"></path>
                        </svg>
                        <span>Comment</span>
                    </button>
                    <div class="engagement-item" style="cursor:pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path d="m11.79 10.79-4.5 4.5 1.42 1.42 4.5-4.5L17 16V7H8z"></path>
                        </svg>
                        <span>Share</span>
                    </div>
                </div>
                <div class="comments-drawer-container" id="commentsDrawer-${post.id}">
                    ${commentsHTML}
                </div>
                <div class="inline-comment-row">
                    <div class="inline-comment-avatar">
                        ${activeUserCommAvatar}
                    </div>
                      <form onsubmit="submitComment(event, '${post.id}')">
                        <input type="text" id="commentInput-${post.id}" placeholder="Write a comment..." autocomplete="off">
                    </form>
                </div>
            </div>
        `;
        parentContainer.appendChild(postCard);
    }
</script>

</body>
</html>