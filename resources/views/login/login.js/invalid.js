function showInvalidPopup(message) {
    const modalHtml = `
        <div class="modal fade" id="invalidLoginModal" tabindex="-1" aria-labelledby="invalidLoginModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="invalidLoginModalLabel">Login Error</h5>
                        <button type="button" class="btn-close btn-close-white" data-coreui-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p class="fs-5">${message}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Append modal to body
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // Initialize and show the modal using CoreUI/Bootstrap API
    const modalElement = document.getElementById('invalidLoginModal');
    const modal = new coreui.Modal(modalElement);
    modal.show();

    // Remove modal from DOM after it's hidden
    modalElement.addEventListener('hidden.coreui.modal', function () {
        modalElement.remove();
    });
}
