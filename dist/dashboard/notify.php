<script src="<?=$swat?>"></script>
<script>
    function alertPlain(msg){
        Swal.fire(msg[0], msg[1], msg[2]);
    }
    function alertConfirm(msg0, msg1, msg2, det, id, role){
        var str = '';
        swal.fire({ title: msg0, text: msg1, icon: msg2, showCancelButton: true, confirmButtonColor: 'navy', confirmButtonText: 'Confirm' })
        .then((result) => {
            if(result.isConfirmed){
                window.location = `<?=$misc?>?delete=confirm&id=${id}&detail=${det}&role=${role}`;
            }else {
                swal.fire('Aborted!', "Action reverted", 'info');
            }
        });
    }

    <?php 
        if(isset($_SESSION['alert'])){
            if(isset($_SESSION['alert'][0]) && isset($_SESSION['alert'][1])){
                $m_1 = ""; $m_2 = $_SESSION['alert'][1]; $m_3 = "";
                if($_SESSION['alert'][0] == 'error') $m_3 = 'warning';
                $m_1 = strtoupper($_SESSION['alert'][0]);
                $m = json_encode([$m_1, $m_2, $m_3]);
                echo "alertPlain($m);";
            }
        }
    ?>
    
</script>

<?php 
    unset($_SESSION['alert']);
?>