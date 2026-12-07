(function () {
  var host = window.location.hostname;
  var isLocal = host === "localhost" || host === "127.0.0.1";
  var live = "https://buddylocation.com";

  window.DC_SITE_URL = isLocal ? window.location.origin : live;
  window.DC_API_BASE = isLocal
    ? "http://127.0.0.1:8000"
    : "https://buddylocation.com/admin";

  function rewriteNode(el) {
    if (!isLocal || !el || !el.getAttribute) return;
    ["href", "src"].forEach(function (attr) {
      var val = el.getAttribute(attr);
      if (val && val.indexOf(live) === 0) {
        el.setAttribute(attr, window.DC_SITE_URL + val.substring(live.length));
      }
    });
  }

  function rewriteAll(root) {
    if (!isLocal) return;
    var scope = root && root.querySelectorAll ? root : document;
    scope
      .querySelectorAll(
        "link[href], script[src], img[src], source[src], video[src]"
      )
      .forEach(rewriteNode);
  }

  // Links after this script in <head> appear later — observe + run on DOM ready
  if (isLocal && document.documentElement) {
    var obs = new MutationObserver(function (mutations) {
      mutations.forEach(function (m) {
        m.addedNodes.forEach(function (n) {
          if (n.nodeType === 1) {
            rewriteNode(n);
            if (n.querySelectorAll) rewriteAll(n);
          }
        });
      });
    });
    obs.observe(document.documentElement, { childList: true, subtree: true });
    document.addEventListener("DOMContentLoaded", function () {
      rewriteAll(document);
      obs.disconnect();
    });
  }
})();
