<script src="{{ asset('vendor/file-manager/js/file-manager.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let inputIdToUpdate = '';
        var files = document.querySelectorAll('.button-file');
        var image1 = document.getElementById('button-image');
        var image2 = document.getElementById('button-image2');
        var buttonImagesClear = document.querySelectorAll('.button-image-clear');

        if (files != null) {
            files.forEach(file => {
                file.addEventListener('click', handleFileButtonClick);
            });
        }

        if (image1 != null) {
            image1.addEventListener('click', (event) => {
                handleFileButtonClick(event, 'image1')
            });
        }

        if (image2 != null) {
            image2.addEventListener('click', (event) => {
                handleFileButtonClick(event, 'image2')
            });
        }

        if (buttonImagesClear != null) {
            buttonImagesClear.forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById(this.getAttribute('data-id')).value = '';
                });
            });
        }
    });


    function handleFileButtonClick(event, inputId = null) {
        event.preventDefault();

        if (!inputId) {
            inputId = this.getAttribute('data-id');
        }

        if (inputId) {
            inputIdToUpdate = inputId;
        } else {
            inputIdToUpdate = this.parentElement.parentElement.querySelector('input').id;
        }

        window.open('/file-manager/fm-button', 'fm', 'width=1400,height=800');
    }

    // set file link
    function fmSetLink(url) {
        document.getElementById(inputIdToUpdate).value = url;
    }
</script>
