(function() {
  var config = window.AD_CONFIG || {};
  if (!config.trackUrl) return;

  function sendEvent(eventType) {
    if (typeof fetch !== "undefined") {
      fetch(config.trackUrl, {
        method: "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        body: JSON.stringify({ event: eventType })
      }).catch(function() {});
    }
  }

  function trackImpression() {
    sendEvent("impression");
  }

  function trackClick(e) {
    e.preventDefault();
    sendEvent("click");
    if (config.clickUrl) {
      window.open(config.clickUrl, "_blank", "noopener");
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function() {
      trackImpression();
      var link = document.getElementById("ad-image-link");
      if (link) link.addEventListener("click", trackClick);
    });
  } else {
    trackImpression();
    var link = document.getElementById("ad-image-link");
    if (link) link.addEventListener("click", trackClick);
  }
})();