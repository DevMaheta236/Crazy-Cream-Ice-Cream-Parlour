<?php
// Success Message
if (isset($success_msg)) {
    foreach ($success_msg as $msg) {
        echo '<script>swal("'.$msg.'", "", "success");</script>';
    }
}

// Warning Message
if (isset($warning_msg)) {
    foreach ($warning_msg as $msg) {
        echo '<script>swal("'.$msg.'", "", "warning");</script>';
    }
}

// Info Message
if (isset($info_msg)) {
    foreach ($info_msg as $msg) {
        echo '<script>swal("'.$msg.'", "", "info");</script>';
    }
}

// Error Message
if (isset($error_msg)) {
    foreach ($error_msg as $msg) {
        echo '<script>swal("'.$msg.'", "", "error");</script>';
    }
}

?>