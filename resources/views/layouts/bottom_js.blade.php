<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.15.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/iCheck/1.0.2/icheck.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.min.js"></script>

<!-- Validate forms -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/additional-methods.min.js"></script>

<!-- select2 -->
<script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>

<!-- Toast -->
<script src="{{ asset('vendor/toast/jquery.toaster.js') }}"></script>

<!-- Table to json -->
<script src="{{ asset('vendor/table-to-json/lib/jquery.tabletojson.min.js') }}"></script>

<!-- jquery-confirm https://craftpip.github.io/jquery-confirm/ -->
<script src="{{ asset('vendor/jquery-confirm2/dist/jquery-confirm.min.js') }}"></script>

<!-- Switchery -->
<script src="{{ asset('vendor/switchery/dist/switchery.min.js') }}"></script>

<!-- Wait Me (loading) -->
<script src="{{ asset('vendor/jquery-waitme/waitMe.min.js') }}"></script>

<!-- Date Range Picker -->
<script src="{{ asset('packages/daterangepicker/daterangepicker.js') }}"></script>

<!-- Moment -->
<script src="{{ asset('packages/daterangepicker/moment.min.js') }}"></script>

<!-- Chart JS -->
<script src="{{ asset('vendor/chart.js/dist/Chart.min.js') }}"></script>

<!-- Fseditor -->
<script src="{{ asset('packages/widearea/widearea.js') }}"></script>


<script>
$(document).ready(function() {

    $('.select-2-plug').select2({
        theme: "bootstrap",
        width: '100%' 
    });

    $('.select-2-plug-tags').select2({
        theme: "bootstrap",
        tags: true,
        tokenSeparators: [',', ' ']
    });

    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
    
    elems.forEach(function(elem) {
        if(elem != null)
        {
            var init = new Switchery(elem, {
                color             : '#00A65A'
                , secondaryColor    : '#F73838'
                , jackColor         : '#fff'
                , jackSecondaryColor: null
                , className         : 'switchery'
                , disabled          : false
                , disabledOpacity   : 0.5
                , speed             : '0.4s'
                , size              : 'small'
            });
        }
    });
});

// Custom scripts loaded AFTER AdminLTE JavaScript (inlined for show)
if (Boolean(sessionStorage.getItem("sidebar-toggle-collapsed"))) {
  $("body").removeClass('sidebar-collapse')
}

$('.sidebar-toggle').click(function() {
  event.preventDefault();
  if (Boolean(sessionStorage.getItem("sidebar-toggle-collapsed"))) {
    sessionStorage.setItem("sidebar-toggle-collapsed", "");
  } else {
    sessionStorage.setItem("sidebar-toggle-collapsed", "1");
  }
});
  
$(document).ready(function() {
   if (Boolean(sessionStorage.getItem('sidebar-toggle-collapsed'))) {
      var body = document.getElementsByTagName('body')[0];
      body.className = body.className + ' sidebar-collapse';
    }
});


wideArea(); //without selector, to search all textarea(s) in the page

// none, bounce, rotateplane, stretch, orbit,
// roundBounce, win8, win8_linear or ios
var current_effect = 'stretch'; //

function showLoadingBar(msg="Please wait...", container=".content-wrapper"){
    $(container).waitMe({
			effect: current_effect,
			text: msg,
			bg: 'rgba(255,255,255,0.7)',
			color:'#0E9356',
            fontSize: '20px',
		});
}

function hideLoadingBar(container=".content-wrapper"){
    $(container).waitMe('hide');
}

function responseSecurityCheck(xhr){
    if (xhr.status === 401 || xhr.status === 403) {
        $.confirm({
            title: 'Security Alert',
            content: "Maybe you need to log in OR you are trying to use not allowed resources! Reload page?",
            buttons: {
                Reload: function () {
                    window.location.reload();
                },
                No: function () {
                    return;
                }
            }
        });
    }
    else
    {
        return true;    
    }
    
}

$.getJSON('https://api.ipify.org?format=json', function(data) {
  console.log(data.ip);
  $("#client_ip").html(data.ip);
});

</script>
