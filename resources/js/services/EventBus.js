const listeners = {};

export default {
  on(event, callback) {
    if (!listeners[event]) {
      listeners[event] = [];
    }
    listeners[event].push(callback);
  },

  off(event, callback) {
    if (!listeners[event]) return;
    listeners[event] = listeners[event].filter((listener) => listener !== callback);
  },

  emit(event, payload = null) {
    if (!listeners[event]) return;
    listeners[event].forEach((listener) => listener(payload));
  }
};
