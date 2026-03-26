$(document).ready(function () {
    $('#updatePasswordModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var distributorId = button.data('id');

        $('#distributor_id').val(distributorId);
    });

    // Handle form submission with AJAX
    $('#updatePasswordForm').on('submit', function (e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: "{{ route('distributor.update-password') }}", // Fixed route name
            method: "POST",
            data: formData,
            success: function (response) {
                alert(response.message);
                $('#updatePasswordModal').modal('hide');
                location.reload(); 
            },
            error: function (xhr) {
                alert("Failed to update password");
            }
        });
        
    });
});
