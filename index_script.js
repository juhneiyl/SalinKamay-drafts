async function loadPosts() {
    try {
        const response = await fetch('fetch_posts.php');
        
        const textResponse = await response.text();
        console.log("Raw response:", textResponse);
        
        const posts = JSON.parse(textResponse);
        renderFeed(posts); 
    } catch (e) {
        console.error("Failed to load posts:", e);
    }
}

async function createNewPost() {
    const content = document.getElementById('composerInputText').value;
    const imageData = attachedPostImageBase64;
    const formData = new FormData();

    formData.append('content', content);
    formData.append('image_url', imageData);

    const response = await fetch('create_post.php', { method: 'POST', body: formData });
    const result = await response.text();

    console.log("Post created:", result);
    document.getElementById('composerInputText').value = "";

    removeAttachedImage();
    loadPosts(); 
}

async function deletePost(postId) {
    const formData = new FormData();
    formData.append('id', postId);
    const response = await fetch('delete_post.php', { method: 'POST', body: formData });
    loadPosts(); 
}

async function savePostEdit() {
    const newText = document.getElementById('editPostTextArea').value;
    const formData = new FormData();
    
    formData.append('id', editingPostId);
    formData.append('content', newText);
    
    const response = await fetch('update_post.php', { method: 'POST', body: formData });
    
    closeEditModal();
    loadPosts();
}

window.addEventListener('DOMContentLoaded', () => {
    loadPosts(); 
});