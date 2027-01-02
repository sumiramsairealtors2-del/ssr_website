images_upload_handler: async (blobInfo, progress) => {

    const formData = new FormData();

    formData.append('file', blobInfo.blob(), blobInfo.filename());

    const response = await fetch('/admin/careers/editor-image', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector(
                'meta[name="csrf-token"]'
            ).getAttribute('content'),
            'Accept': 'application/json'
        },
        body: formData
    });

    if (!response.ok) {
        throw new Error('Image upload failed.');
    }

    const result = await response.json();

    return result.location;
},
document.addEventListener('DOMContentLoaded', function () {

    if (typeof tinymce === 'undefined') {
        console.error('TinyMCE library is not loaded.');
        return;
    }

   tinymce.init({

    // Required for GPL-compatible self-hosted usage
    license_key: 'gpl',

    selector: 'textarea.js-editor',

    height: 450,
    min_height: 350,

    menubar: 'file edit view insert format tools table',

    plugins: [
        'advlist',
        'autolink',
        'lists',
        'link',
        'image',
        'media',
        'table',
        'code',
        'fullscreen',
        'preview',
        'searchreplace',
        'wordcount',
        'visualblocks',
        'charmap',
        'help'
    ],

    toolbar: [
        'undo redo | blocks fontfamily fontsize',
        'bold italic underline strikethrough | forecolor backcolor',
        'alignleft aligncenter alignright alignjustify',
        'bullist numlist | outdent indent',
        'link image media table | blockquote',
        'code fullscreen preview'
    ].join(' | '),

    toolbar_mode: 'sliding',

    branding: false,
    promotion: false,
    resize: true

});

});