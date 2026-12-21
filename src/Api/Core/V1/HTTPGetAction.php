<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * HTTPGetAction describes an action based on HTTP Get requests.
 */
class HTTPGetAction implements JsonSerializable
{
    /**
     * host is the host name to connect to, defaults to the pod IP. You probably want
     * to set "Host" in httpHeaders instead.
     */
    private string|null $host = null;

    /**
     * httpHeaders are the custom headers to set in the request. HTTP allows repeated
     * headers.
     */
    private HTTPHeaderList $httpHeaders;

    /**
     * path is the path to access on the HTTP server.
     */
    private string|null $path = null;

    /**
     * port is the name or number of the port to access on the container. Number must
     * be in the range 1 to 65535. Name must be an IANA_SVC_NAME.
     */
    private string|int $port;

    /**
     * protocol selects the wire protocol for the probe connection. Nil defaults to
     * HTTP/1.1.
     */
    private string|null $protocol = null;

    /**
     * scheme is the scheme to use for connecting to the host. Defaults to HTTP.
     */
    private string|null $scheme = null;

    public function __construct(string|int $port)
    {
        $this->httpHeaders = new HTTPHeaderList();
        $this->port = $port;
    }

    public function getHost(): string|null
    {
        return $this->host;
    }

    public function getPath(): string|null
    {
        return $this->path;
    }

    public function getPort(): string|int
    {
        return $this->port;
    }

    public function getProtocol(): string|null
    {
        return $this->protocol;
    }

    public function getScheme(): string|null
    {
        return $this->scheme;
    }

    public function httpHeaders(): HTTPHeaderList
    {
        return $this->httpHeaders;
    }

    public function setHost(string $host): self
    {
        $this->host = $host;

        return $this;
    }

    public function setHttpHeaders(HTTPHeaderList $httpHeaders): self
    {
        $this->httpHeaders = $httpHeaders;

        return $this;
    }

    public function setPath(string $path): self
    {
        $this->path = $path;

        return $this;
    }

    public function setPort(string|int $port): self
    {
        $this->port = $port;

        return $this;
    }

    public function setProtocol(string $protocol): self
    {
        $this->protocol = $protocol;

        return $this;
    }

    public function setScheme(string $scheme): self
    {
        $this->scheme = $scheme;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'host' => $this->host,
            'httpHeaders' => $this->httpHeaders,
            'path' => $this->path,
            'port' => $this->port,
            'protocol' => $this->protocol,
            'scheme' => $this->scheme,
        ]);
    }
}
