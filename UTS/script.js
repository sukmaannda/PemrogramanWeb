// User database
const users = {
    admin: { password: 'admin123', role: 'admin' },
    member: { password: 'member123', role: 'member' }
};

// Session management
let currentUser = null;
let uploadedFiles = [];

// Check for remembered login on page load
$(document).ready(function() {
    const rememberedUser = getCookie('rememberedUser');
    if (rememberedUser) {
        const userData = JSON.parse(rememberedUser);
        autoLogin(userData.username, userData.role);
    }
});

// Cookie functions
function setCookie(name, value, days) {
    const d = new Date();
    d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
    document.cookie = name + "=" + value + ";expires=" + d.toUTCString() + ";path=/";
}

function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for(let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}

function deleteCookie(name) {
    document.cookie = name + "=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/;";
}

// Navigation functions
function showHome() {
    $('#homeSection').addClass('show');
    $('#loginSection, #adminDashboard, #memberDashboard').removeClass('show');
}

function showLogin() {
    $('#loginSection').addClass('show');
    $('#homeSection, #adminDashboard, #memberDashboard').removeClass('show');
}

function autoLogin(username, role) {
    currentUser = { username, role };
    
    if (role === 'admin') {
        $('#adminUsername').text(username);
        $('#adminDashboard').addClass('show');
    } else {
        $('#memberUsername').text(username);
        $('#memberDashboard').addClass('show');
    }
    
    $('#homeSection, #loginSection').removeClass('show');
    $('#logoutBtn').show();
}

// Login form validation with jQuery
$('#loginForm').on('submit', function(e) {
    e.preventDefault();
    
    const username = $('#username').val().trim();
    const password = $('#password').val();
    const rememberMe = $('#rememberMe').is(':checked');
    
    // Validation
    if (username === '' || password === '') {
        showAlert('Mohon isi semua field!', 'danger');
        return;
    }
    
    // Authenticate
    if (users[username] && users[username].password === password) {
        currentUser = {
            username: username,
            role: users[username].role
        };
        
        // Remember me functionality
        if (rememberMe) {
            setCookie('rememberedUser', JSON.stringify({
                username: username,
                role: users[username].role
            }), 7);
        }
        
        showAlert('Login berhasil!', 'success');
        
        setTimeout(() => {
            $('#loginSection').removeClass('show');
            $('#logoutBtn').show();
            
            if (currentUser.role === 'admin') {
                $('#adminUsername').text(username);
                $('#adminDashboard').addClass('show');
            } else {
                $('#memberUsername').text(username);
                $('#memberDashboard').addClass('show');
            }
        }, 1000);
    } else {
        showAlert('Username atau password salah!', 'danger');
        // Form effect dengan jQuery
        $('#loginForm').effect('shake', { times: 2, distance: 5 }, 300);
    }
});

function showAlert(message, type) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('#loginAlert').html(alertHtml);
    
    // Auto hide alert after 3 seconds with jQuery animation
    setTimeout(() => {
        $('#loginAlert .alert').fadeOut(500, function() {
            $(this).remove();
        });
    }, 3000);
}

function logout() {
    currentUser = null;
    deleteCookie('rememberedUser');
    
    $('#adminDashboard, #memberDashboard').removeClass('show');
    $('#logoutBtn').hide();
    $('#loginForm')[0].reset();
    showHome();
    
    // Show logout message
    $('#homeSection').prepend(`
        <div class="container mt-3">
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                Anda telah berhasil logout!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    `);
}

// File upload with jQuery
$('#fileInput').on('change', function(e) {
    const file = e.target.files[0];
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const imgData = e.target.result;
            uploadedFiles.push({
                name: file.name,
                data: imgData,
                date: new Date().toLocaleString('id-ID')
            });
            
            displayUploadedImages();
            
            // Success message with animation
            $('#uploadPreview').html(`
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> File "${file.name}" berhasil diupload!
                </div>
            `).hide().fadeIn(500);
            
            setTimeout(() => {
                $('#uploadPreview').fadeOut(500, function() {
                    $(this).html('');
                });
            }, 3000);
        };
        
        reader.readAsDataURL(file);
    } else {
        $('#uploadPreview').html(`
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> Mohon pilih file gambar yang valid!
            </div>
        `);
    }
});

function displayUploadedImages() {
    let html = '<h5 class="mt-4"><i class="fas fa-images"></i> Gambar yang Diupload:</h5>';
    uploadedFiles.forEach((file, index) => {
        html += `
            <div class="col-md-4 mb-3">
                <div class="card">
                    <img src="${file.data}" class="card-img-top" style="height:200px;object-fit:cover;">
                    <div class="card-body">
                        <p class="card-text mb-1"><strong>${file.name}</strong></p>
                        <small class="text-muted">${file.date}</small><br>
                        <button class="btn btn-sm btn-danger mt-2" onclick="deleteImage(${index})">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    $('#uploadedImages').html(html);
}

function deleteImage(index) {
    if (confirm('Yakin ingin menghapus gambar ini?')) {
        uploadedFiles.splice(index, 1);
        displayUploadedImages();
    }
}

// Drag and drop functionality
const uploadArea = document.getElementById('uploadArea');

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#8b1428';
    uploadArea.style.background = '#fff';
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.style.borderColor = '#c41e3a';
    uploadArea.style.background = '#f8f9fa';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#c41e3a';
    uploadArea.style.background = '#f8f9fa';
    
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        document.getElementById('fileInput').files = e.dataTransfer.files;
        $('#fileInput').trigger('change');
    }
});