#!/usr/bin/env bash
set -e

PORT="${PORT:-8000}"
HOST_IP=$(hostname -I | awk '{print $1}')

echo "Menjalankan FPK Mentoring di jaringan."
echo "Akses dari komputer ini   : http://localhost:${PORT}"
echo "Akses dari HP/perangkat   : http://${HOST_IP}:${PORT}"
echo "Pastikan HP terhubung ke WiFi yang sama."
echo "Ctrl+C untuk berhenti."
echo ""

php artisan serve --host=0.0.0.0 --port="${PORT}"
