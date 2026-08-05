document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-property-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            
            const propertyId = this.getAttribute('data-id');
            const propertyTitle = this.getAttribute('data-title');
            
            Swal.fire({
                background: '#ffffff',
                color: '#0f172a',
                title: 'Delete Property',
                html: `
                    <div class="modal-text-muted">
                        You are about to permanently delete <strong class="text-dark">"${propertyTitle}"</strong>. 
                        This action is irreversible and will permanently remove all associated layout configurations and data.
                    </div>
                `,
                customClass: {
                    popup: 'rounded-2 border border-light-subtle shadow-sm p-4',
                    title: 'fw-bold text-start p-0 m-0 fs-6 text-dark tracking-tight',
                    htmlContainer: 'text-start text-muted m-0 mt-2 p-0 modal-text-muted',
                    actions: 'w-100 justify-content-end gap-2 m-0 mt-4 p-0',
                    confirmButton: 'btn btn-danger btn-sm order-2 px-3 fw-semibold m-0',
                    cancelButton: 'btn btn-light btn-sm order-1 px-3 fw-semibold border text-secondary m-0'
                },
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: 'Delete Permanently',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${propertyId}`).submit();
                }
            });
        });
    });

    // const toggleButtons = document.querySelectorAll('.btn-toggle-status');
    // toggleButtons.forEach(button => {
    //     button.addEventListener('click', function () {
    //         const propertyId = this.getAttribute('data-id');
    //         const actionType = this.getAttribute('data-action');
    //         const targetForm = document.getElementById(`status-form-${propertyId}`);
    //         const hiddenNoteInput = document.getElementById(`note-input-${propertyId}`);
    
    //         const baseDialogConfig = {
    //             background: '#ffffff',
    //             color: '#0f172a',
    //             customClass: {
    //                 popup: 'rounded-2 border border-light-subtle shadow-sm p-4',
    //                 title: 'fw-bold text-start p-0 m-0 fs-6 text-dark tracking-tight',
    //                 htmlContainer: 'text-start text-muted m-0 mt-2 p-0 modal-text-muted',
    //                 actions: 'w-100 justify-content-end gap-2 m-0 mt-4 p-0',
    //                 confirmButton: 'btn btn-sm order-2 px-3 fw-semibold m-0',
    //                 cancelButton: 'btn btn-light btn-sm order-1 px-3 fw-semibold border text-secondary m-0',
    //                 input: 'form-control form-control-sm m-0 mt-3 rounded-1 border-light-subtle modal-text-input'
    //             },
    //             buttonsStyling: false,
    //             showCancelButton: true,
    //             cancelButtonText: 'Cancel',
    //             reverseButtons: true
    //         };
    
    //         if (actionType === 'unsuspend') {
    //             Swal.fire({
    //                 ...baseDialogConfig,
    //                 title: 'Unsuspend Property',
    //                 text: 'This will restore visibility and make the property layout available for public bookings again.',
    //                 confirmButtonText: 'Restore Listing',
    //                 customClass: {
    //                     ...baseDialogConfig.customClass,
    //                     confirmButton: 'btn btn-dark btn-sm order-2 px-3 fw-semibold m-0'
    //                 }
    //             }).then((result) => {
    //                 if (result.isConfirmed) {
    //                     targetForm.submit();
    //                 }
    //             });
    //         } else {
    //             Swal.fire({
    //                 ...baseDialogConfig,
    //                 title: 'Suspend Property Listing',
    //                 text: 'Please provide a documented reason for taking down this property listing.',
    //                 input: 'textarea',
    //                 inputPlaceholder: 'e.g., policy violation, maintenance, or irregular activities...',
    //                 confirmButtonText: 'Suspend Listing',
    //                 customClass: {
    //                     ...baseDialogConfig.customClass,
    //                     confirmButton: 'btn btn-danger btn-sm order-2 px-3 fw-semibold m-0'
    //                 },
    //                 preConfirm: (inputValue) => {
    //                     if (!inputValue || inputValue.trim() === '') {
    //                         Swal.showValidationMessage('A suspension reference note is required.');
    //                         const validationMsg = document.querySelector('.swal2-validation-message');
    //                         if (validationMsg) {
    //                             validationMsg.style.fontSize = '12px';
    //                             validationMsg.style.background = '#fef2f2';
    //                             validationMsg.style.color = '#991b1b';
    //                             validationMsg.style.border = '1px solid #fee2e2';
    //                             validationMsg.style.padding = '8px 12px';
    //                             validationMsg.style.borderRadius = '4px';
    //                             validationMsg.style.marginTop = '10px';
    //                         }
    //                         return false;
    //                     }
    //                     return inputValue;
    //                 }
    //             }).then((result) => {
    //                 if (result.isConfirmed) {
    //                     hiddenNoteInput.value = result.value;
    //                     targetForm.submit();
    //                 }
    //             });
    //         }
    //     });
    // });
});