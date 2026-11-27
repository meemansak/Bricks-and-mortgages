/**
 * Playground CLI 3.1.66 listens on all interfaces by default.
 * Force its numeric-port listeners to IPv4 loopback for this local preview.
 */
const { Server } = require('node:net');
const listen = Server.prototype.listen;

Server.prototype.listen = function (port, ...options) {
  if (typeof port === 'number') return listen.call(this, port, '127.0.0.1', ...options);
  return listen.call(this, port, ...options);
};
