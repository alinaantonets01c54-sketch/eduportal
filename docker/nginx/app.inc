root /var/www/html/public;
index index.php;
charset utf-8;
client_max_body_size 12m;
server_tokens off;

gzip on;
gzip_types text/css application/javascript application/json image/svg+xml;

add_header X-Content-Type-Options nosniff always;
add_header X-Frame-Options SAMEORIGIN always;
add_header Referrer-Policy strict-origin-when-cross-origin always;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location /build/ {
    expires 1y;
    add_header Cache-Control "public, immutable";
    try_files $uri =404;
}

location ~ \.php$ {
    try_files $uri =404;
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    fastcgi_pass app:9000;
    fastcgi_hide_header X-Powered-By;
}

location ~ /\.(?!well-known) {
    deny all;
}
