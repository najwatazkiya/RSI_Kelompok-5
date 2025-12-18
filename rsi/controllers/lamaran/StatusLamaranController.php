<?php
require_once "models/Lamaran.php";

class StatusLamaranController {

    public function update() {
        $model = new Lamaran();
        $model->updateStatus($_POST['id'], $_POST['status']);

        header("Location: index.php?page=riwayat-lamaran");
    }
}
