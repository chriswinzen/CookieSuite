FROM debian:bookworm-slim

RUN apt-get update && apt-get install -y --no-install-recommends \
    postfix \
    ca-certificates \
    && rm -rf /var/lib/apt/lists/*

RUN postconf -e 'inet_interfaces = all' \
    && postconf -e 'inet_protocols = ipv4' \
    && postconf -e 'mydestination = localhost' \
    && postconf -e 'mynetworks = 127.0.0.0/8 172.16.0.0/12 192.168.0.0/16' \
    && postconf -e 'smtpd_relay_restrictions = permit_mynetworks,reject_unauth_destination' \
    && postconf -e 'smtp_tls_security_level = may' \
    && postconf -e 'myhostname = mail.example.de'

EXPOSE 25

CMD ["postfix", "start-fg"]
