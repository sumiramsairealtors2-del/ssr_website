<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>

tinymce.init({
    selector: '#content',
    license_key: 'gpl',
    height: 450,
    menubar: 'file edit view insert format tools table',
    plugins: 'lists link image media table code fullscreen preview',
    toolbar: [
        'undo redo | blocks fontfamily fontsize',
        'bold italic underline strikethrough | forecolor backcolor',
        'alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table blockquote | code fullscreen preview'
    ],
    font_size_formats: '12px 14px 15px 16px 18px 24px 36px',
    content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 15px; }'
});
