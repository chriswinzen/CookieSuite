FROM debian:bookworm-slim

RUN apt-get update && apt-get install -y --no-install-recommends \
    postfix \
    ca-certificates \
    && rm -rf /var/lib/apt/lists/*

# Only containers in the Docker network may relay
RUN postconf -e 'inet_interfaces = all' \
    && postconf -e 'inet_protocols = ipv4' \
    && postconf -e 'mydestination = localhost' \
    && postconf -e 'mynetworks = 127.0.0.0/8 172.16.0.0/12' \
    && postconf -e 'smtpd_relay_restrictions = permit_mynetworks,reject_unauth_destination' \
    && postconf -e 'smtp_tls_security_level = may'

EXPOSE 25

# Hostname via environment variable (must match rDNS/SPF/DKIM of the sender domain)
CMD ["sh", "-c", "postconf -e \"myhostname=${POSTFIX_HOSTNAME:-mail.cookiecraft.bizfactory.tech}\" && exec postfix start-fg"]
