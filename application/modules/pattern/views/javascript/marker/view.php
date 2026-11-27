<script type="text/javascript">
    function print_<?php echo $methodid ?>() {
        alert();
        $('#form_<?php echo $methodid ?>').submit();
    }
</script>
<?php $this->load->view($path_template . '/library/javascript/dashboard_table2');
