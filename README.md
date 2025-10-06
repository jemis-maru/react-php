# ReactPHP vs Traditional PHP Performance Comparison

This project demonstrates the performance differences between ReactPHP's asynchronous server and traditional PHP's blocking approach when handling concurrent requests.

## Overview

The project contains two servers:
- **ReactPHP Server** (`server.php`): An asynchronous, non-blocking HTTP server
- **Traditional PHP Server** (`traditional.php`): A traditional blocking PHP script served via PHP's built-in server

Both servers simulate a 5-second delay to demonstrate how they handle concurrent requests differently.

## Prerequisites

- PHP 7.4 or higher
- Composer

## Installation

1. Clone or download this project
2. Install dependencies:
   ```bash
   composer install
   ```

## Running the Servers

### ReactPHP Async Server

```bash
php server.php
```

The server will start at `http://127.0.0.1:8080`

### Traditional PHP Server

```bash
php -S 127.0.0.1:8000
```

The server will start at `http://127.0.0.1:8000`

## Testing Performance

To see the performance difference, you need to test concurrent requests. Open **two separate terminals** and run the following commands simultaneously:

### For ReactPHP Server (Terminal 1 & 2):
```bash
curl http://127.0.0.1:8080
```

### For Traditional PHP Server (Terminal 1 & 2):
```bash
curl http://127.0.0.1:8000/traditional.php
```

## Expected Results

### ReactPHP Server
- **Both requests complete in ~5 seconds**
- The asynchronous nature allows multiple requests to be processed concurrently
- Each request takes exactly 5 seconds regardless of how many concurrent requests are made

### Traditional PHP Server
- **First request**: ~5 seconds
- **Second request** (if started simultaneously): ~10 seconds
- The blocking nature means the second request must wait for the first to complete
- Total time for both requests: ~10 seconds

## Key Differences

| Aspect | ReactPHP | Traditional PHP |
|--------|----------|-----------------|
| **Concurrency** | Non-blocking, handles multiple requests simultaneously | Blocking, processes one request at a time |
| **Response Time** | Consistent 5 seconds per request | 5 seconds for first, 10 seconds for second |
| **Resource Usage** | Single process handles all requests | One process per request |
| **Scalability** | Better for I/O intensive applications | Limited by process/thread availability |

## Use Cases

### ReactPHP is ideal for:
- Real-time applications (chat, notifications)
- API servers with high concurrency
- Applications with many I/O operations
- WebSocket servers

### Traditional PHP is suitable for:
- Simple web applications
- CRUD operations
- When using traditional hosting
- Smaller applications with low concurrency

## Project Structure

```
.
├── composer.json          # Project dependencies
├── composer.lock          # Lock file for dependencies
├── server.php            # ReactPHP async server
├── traditional.php       # Traditional PHP script
├── vendor/               # Composer dependencies
└── README.md            # This file
```

## Dependencies

- **ReactPHP HTTP**: Asynchronous HTTP server
- **ReactPHP Event Loop**: Event-driven programming
- **ReactPHP Promise**: Promise implementation for async operations

## Learning Resources

- [ReactPHP Documentation](https://reactphp.org/)
- [ReactPHP HTTP Component](https://github.com/reactphp/http)
- [Event-Driven Programming](https://en.wikipedia.org/wiki/Event-driven_programming)

## Conclusion

This demonstration shows how ReactPHP's asynchronous architecture can significantly improve performance for concurrent requests compared to traditional blocking PHP. The choice between them depends on your specific use case and requirements.
