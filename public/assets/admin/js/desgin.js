
<script src="https://cdn.jsdelivr.net/npm/tinymce@8.12.0/tinymce.min.js"></script>

document.addEventListener('DOMContentLoaded', function () {
    tinymce.init({
        selector: 'textarea.js-editor',
        license_key: 'gpl', // free self-hosted licence, no API key needed
        height: 450,

        menubar: 'file edit view insert format tools table',

        plugins: 'lists advlist link image media table code fullscreen preview',

        // Three rows, same as your screenshot
        toolbar: [
            'undo redo | blocks fontfamily fontsize',
            'bold italic underline strikethrough forecolor backcolor',
            'alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table blockquote | code fullscreen preview'
        ],
        toolbar_mode: 'wrap',

        font_size_formats: '12px 13px 14px 15px 16px 18px 20px 24px 30px 36px',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 15px; }',

        branding: false,
        promotion: false,

        setup: function (editor) {
            // Copies editor content into the textarea so Laravel receives it
            editor.on('change input undo redo', function () {
                editor.save();
            });
        }
    });
});
