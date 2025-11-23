<?php

class LojaConfiavel
{
    public function get_domain_info($domain) {}

    public function has_ssl($domain)
    {
        $host = "ssl://{$domain}:443";
        $context = stream_context_create(['ssl' => ['capture_peer_cert' => true]]);
        $socket = @stream_socket_client($host, $errno, $errstr, 3, STREAM_CLIENT_CONNECT, $context);

        return $socket !== false;
    }
}
