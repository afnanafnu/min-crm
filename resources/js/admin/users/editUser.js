$(document).ready(function () {
    // Edit button click
    $(document).on('click', '.edit-btn', function () {
        let userId = $(this).data('id');

        $.ajax({
            url: `/admin/users/edit/${userId}`,
            method: 'GET',
            success: function (response) {
                // Fill modal fields
                $('#editUserModal #name').val(response.name);
                $('#editUserModal #email').val(response.email);
                $('#editUserModal #role').val(response.role);
                $('#editUserModal #edit_user_id').val(response.id);

                // Show modal
                const myModalEl = document.getElementById('editUserModal');
                const myModal = new Modal(myModalEl); // Modal is now defined
                myModal.show();
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Failed to fetch user data!'
                });
            }
        });
    });


    // Update form submit
    $('#editUserForm').submit(function (e) {
        e.preventDefault();
        const userId = $('#edit_user_id').val();
        const data = $(this).serialize();

        $.ajax({
            url: `/admin/users/update/`,
            type: 'post',
            data: data,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response.success) {
                    $('#editUserModal').modal('hide');
                    toastr.success('User updated successfully');
                    $('#users-table').DataTable().ajax.reload();
                } else {
                    toastr.error(response.message || 'Failed to update user');
                }
            },
            error: function (xhr) {
                toastr.error('Something went wrong');
            }
        });
    });
});

