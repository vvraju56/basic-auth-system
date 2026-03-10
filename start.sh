#!/bin/bash
# Auth System - Start with Docker

echo "======================================="
echo "   Starting Auth System with Docker"
echo "======================================="
echo ""

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "ERROR: Docker is not running!"
    echo "Please start Docker Desktop first."
    exit 1
fi

echo "Building and starting containers..."
docker-compose up -d --build

echo ""
echo "Waiting for services to start..."
sleep 15

echo ""
echo "======================================"
echo "   All Services Started!"
echo "======================================"
echo ""
echo "Access the application:"
echo "  http://localhost:8000"
echo ""
echo "Database credentials:"
echo "  MySQL:    root / root"
echo "  Redis:    localhost:6379"
echo "  MongoDB:  localhost:27017"
echo ""
echo "To view logs: docker-compose logs -f"
echo "To stop:     docker-compose down"
echo ""
