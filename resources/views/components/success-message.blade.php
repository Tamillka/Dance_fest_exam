@if(session('success'))
    <div class="toast-message success-message">
        <i class="fa-solid fa-circle-check me-2"></i>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="toast-message error-message">
        <i class="fa-solid fa-circle-xmark me-2"></i>
        {{ session('error') }}
    </div>
@endif
<script>
    setTimeout(() => {
        const toast = document.querySelector('.toast-message');
        if (toast) {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 500);
        }
    }, 3000);
</script>