<script>

var focused = false;

$(function() {
    checkNotifications()
    setInterval( checkNotifications, 10000 );
});

function checkNotifications(){

    if(!document.hasFocus())
        return

    $.ajax({
        url: '{{url("check-notifications")}}',
        method: "GET",
        data: [],
        success: function (response) {
            $.each(response, function(id, notification) {
                $.toaster({
                    timeout: 5000,
                    priority: notification.level,
                    title: notification.title,
                    message: notification.message,
                    onclick: function () {
                        //alert("You clicked Me!");
                    }
                });

                markAsRead(id);
            });
        },
        error: function (xhr) {
            $.toaster({ priority: 'error', title: 'Oops', message: xhr.responseJSON.message });
            if(xhr.responseJSON.message == "Unauthenticated.")
            {
                window.location.href = '/login';
            }
        }
    });
}

function markAsRead(id){
    $.ajax({
        url: '{{url("mark-notification-as-read")}}/'+id,
        method: "GET",
        data: [],
        success: function (response) {
            console.log(response);
        },
        error: function (xhr) {
            $.toaster({ priority: 'error', title: 'Oops', message: xhr.responseJSON.message });
        }
    });
}

// Active
window.addEventListener('focus', function(){
    focused = true;
});

// Inactive
window.addEventListener('blur', function(){
    focused = false;
});

</script>
