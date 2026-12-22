<script>
(function () {
    var heartbeatUrl = <?php echo json_encode(site_url('Presence/heartbeat')); ?>;
    var heartbeatInterval = 60000;

    function sendHeartbeat() {
        if (document.visibilityState === 'hidden') {
            return;
        }

        fetch(heartbeatUrl, {
            method: 'POST',
            credentials: 'same-origin',
            keepalive: true,
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                value: 1,
                page: window.location.pathname
            })
        }).then(function (response) {
            if (!response.ok) {
                console.warn('Heartbeat monitoring gagal:', response.status);
            }
        }).catch(function (error) {
            console.warn('Heartbeat monitoring gagal:', error);
        });
    }

    window.setInterval(sendHeartbeat, heartbeatInterval);
})();
</script>
