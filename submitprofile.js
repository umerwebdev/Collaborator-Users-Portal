  window.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('fileInput');
    const form = document.getElementById('uploadForm');

    fileInput.addEventListener('change', function () {
      if (fileInput.files.length > 0) {
        form.submit();
         fileInput.value = '';
      }
    });
  });