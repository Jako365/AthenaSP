function toggleCreateForm() {
    const form = document.getElementById('create-form');
    if (form) {
        form.style.display = form.style.display === 'none' || form.style.display === '' ? 'block' : 'none';
    }
}

function toggleGroupOptions() {
    const checkbox = event.target;
    const groupName = document.getElementById('group-name');
    if (groupName) {
        groupName.style.display = checkbox.checked ? 'block' : 'none';
    }
}

function validateCreateForm() {
    const isGroup = document.querySelector('input[name="is_group"]').checked;
    const members = document.querySelectorAll('input[name="members[]"]:checked');
    const groupNameInput = document.getElementById('name');

    if (members.length === 0) {
        alert('Please select at least one member.');
        return false;
    }

    if (isGroup && !groupNameInput.value.trim()) {
        alert('Please enter a group name.');
        return false;
    }

    return true;
}

// Load messages for selected conversation
function loadMessages() {
    const convId = new URLSearchParams(window.location.search).get('conversation_id');
    if (!convId) return;

    const chatMessages = document.getElementById('chat-messages');
    if (!chatMessages) return;

    chatMessages.innerHTML = '<p>Loading messages...</p>';

    fetch(`load_chat.php?conversation_id=${convId}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(html => {
            chatMessages.innerHTML = html;
            // Auto-scroll to bottom
            chatMessages.scrollTop = chatMessages.scrollHeight;
        })
        .catch(error => {
            console.error('Error loading chat:', error);
            chatMessages.innerHTML = '<p>Failed to load messages. Please refresh.</p>';
        });
}

// Auto-load messages when page loads or conversation changes
document.addEventListener('DOMContentLoaded', () => {
    loadMessages();

    // Reload every 10 seconds 
    setInterval(loadMessages, 10000);
});