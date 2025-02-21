<script src="{{asset('guest')}}/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('guest')}}/plugins/simplebar/js/simplebar.min.js"></script>
<script src="{{asset('guest')}}/plugins/metismenu/js/metisMenu.min.js"></script>
{{--<script src="{{asset('guest')}}/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>--}}
<script src="{{ asset('guest') }}/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('guest') }}/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>

<script src="{{asset('guest')}}/js/index.js"></script>
<script src="{{asset('guest')}}/js/app.js"></script>
<script src="https://cdn.rawgit.com/igorescobar/jQuery-Mask-Plugin/1ef022ab/dist/jquery.mask.min.js"></script>
<script>
    $(document).ready(function () {
        var table = $('#example2').DataTable({
            lengthChange: false,
            // scrollX: true,
            buttons: ['copy', 'excel', 'pdf', 'print']
        });

        var table = $('#example5').DataTable({
            lengthChange: false,
            // scrollX: true,
        });

        table.buttons().container()
            .appendTo('#example2_wrapper .col-md-6:eq(0)');
    });
</script>
<script type="text/javascript">
    function zoom() {
        document.body.style.zoom = "95%"
    }
</script>
@stack('script')

