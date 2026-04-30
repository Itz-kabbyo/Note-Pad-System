// Tab switching for auth page
function showTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(function(t) {
        t.classList.remove('active');
    });
    document.querySelectorAll('.tab').forEach(function(t) {
        t.classList.remove('active');
    });

    var content = document.getElementById(tabName + '-tab');
    if (content) content.classList.add('active');

    document.querySelectorAll('.tab').forEach(function(t) {
        if (t.getAttribute('onclick') && t.getAttribute('onclick').includes(tabName)) {
            t.classList.add('active');
        }
    });
}

// Auto-save draft to localStorage
var titleInput = document.querySelector('input[name="title"]');
var contentInput = document.querySelector('textarea[name="content"]');

if (contentInput && !contentInput.value) {
    try {
        var saved = localStorage.getItem('note_draft');
        if (saved) {
            var draft = JSON.parse(saved);
            if (titleInput && !titleInput.value) titleInput.value = draft.title || '';
            contentInput.value = draft.content || '';
        }
    } catch(e) {}
}

if (contentInput) {
    setInterval(function() {
        try {
            localStorage.setItem('note_draft', JSON.stringify({
                title: titleInput ? titleInput.value : '',
                content: contentInput.value
            }));
        } catch(e) {}
    }, 3000);

    var noteForm = document.querySelector('.note-form');
    if (noteForm) {
        noteForm.addEventListener('submit', function() {
            try { localStorage.removeItem('note_draft'); } catch(e) {}
        });
    }
}
