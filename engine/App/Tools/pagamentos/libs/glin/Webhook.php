<?php

namespace Pagamentos\libs\Glin;

class Webhook extends Request {

    public function get() {
        return $this->execute("webhooks", "GET");
    }

    public function create($url) {
        return $this->execute("webhooks", "POST", json_encode([
            "url" => $url,
            "eventTypes" => ["remittance_canceled", "remittance_delivered", "remittance_paid", "remittance_expired", "remittance_created"]
        ]));
    }

    public function delete($id) {
        return $this->execute("webhooks/" . $id, "DELETE");
    }

}
