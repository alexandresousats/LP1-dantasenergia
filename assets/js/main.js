(function () {
    var header = document.querySelector(".site-header");
    var toggle = document.querySelector(".nav-toggle");
    var nav = document.getElementById("site-nav");

    if (toggle && nav) {
        toggle.addEventListener("click", function () {
            var open = toggle.getAttribute("aria-expanded") === "true";
            toggle.setAttribute("aria-expanded", open ? "false" : "true");
            nav.classList.toggle("is-open", !open);
        });

        nav.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                toggle.setAttribute("aria-expanded", "false");
                nav.classList.remove("is-open");
            });
        });
    }

    var backToTop = document.querySelector(".back-to-top");
    var mobileCta = document.querySelector(".mobile-cta");
    var ctaAnchorY = window.scrollY;

    if (backToTop) {
        backToTop.addEventListener("click", function (event) {
            event.preventDefault();
            var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            window.scrollTo({
                top: 0,
                behavior: reduceMotion ? "auto" : "smooth"
            });
        });
    }

    var onScroll = function () {
        var y = window.scrollY;

        if (header) {
            header.classList.toggle("is-scrolled", y > 8);
        }

        if (backToTop) {
            backToTop.classList.toggle("is-visible", y > 400);
        }

        if (mobileCta) {
            if (y < 48) {
                mobileCta.classList.remove("is-visible");
                ctaAnchorY = y;
            } else if (y < ctaAnchorY - 12) {
                mobileCta.classList.add("is-visible");
                ctaAnchorY = y;
            } else if (y > ctaAnchorY + 12) {
                mobileCta.classList.remove("is-visible");
                ctaAnchorY = y;
            }
        }
    };

    if (header || backToTop || mobileCta) {
        onScroll();
        window.addEventListener("scroll", onScroll, { passive: true });
    }

    if (header) {

        var reduceHeaderMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        var finishHeader = function () {
            header.classList.add("is-shown");
            header.classList.remove("is-ready");
        };

        if (reduceHeaderMotion || !header.classList.contains("is-ready")) {
            finishHeader();
        } else {
            var mobileNav = window.matchMedia("(max-width: 760px)").matches;
            var headerDelay = 0.06;
            var headerBits = [];
            var brand = header.querySelector(".brand");
            var actions = header.querySelector(".header-actions");

            if (brand) {
                headerBits.push(brand);
            }

            if (!mobileNav) {
                header.querySelectorAll(".nav-list > li").forEach(function (item) {
                    headerBits.push(item);
                });
            }

            if (actions) {
                headerBits.push(actions);
            }

            headerBits.forEach(function (el, index) {
                el.style.setProperty("--reveal-delay", (headerDelay + index * 0.07).toFixed(2) + "s");
            });

            window.requestAnimationFrame(function () {
                header.classList.add("is-in");
            });

            window.setTimeout(finishHeader, 820 + headerBits.length * 70);
        }
    }

    var typewriter = document.querySelector("[data-typewriter]");

    if (typewriter) {
        var typed = typewriter.querySelector(".hero-typewriter-text");
        var phrases = [];

        try {
            phrases = JSON.parse(typewriter.getAttribute("data-texts") || "[]");
        } catch (err) {
            phrases = [];
        }

        phrases = phrases.filter(function (phrase) {
            return typeof phrase === "string" && phrase.trim() !== "";
        });

        if (typed && phrases.length) {
            var live = typewriter.querySelector(".hero-typewriter-live");
            var reduceTypeMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            if (reduceTypeMotion) {
                typed.textContent = phrases[0];
            } else {
                var phraseIndex = 0;
                var charIndex = 0;
                var typeDelay = 58;
                var holdDelay = 3200;
                var fadeDelay = 480;
                var gapDelay = 180;

                var startNext = function () {
                    typed.textContent = "";
                    charIndex = 0;
                    phraseIndex = (phraseIndex + 1) % phrases.length;

                    if (live) {
                        live.classList.add("is-resetting");
                        live.classList.remove("is-fading");
                        void live.offsetWidth;
                        live.classList.remove("is-resetting");
                    }

                    window.setTimeout(tick, gapDelay);
                };

                var tick = function () {
                    var letters = Array.from(phrases[phraseIndex]);
                    charIndex += 1;
                    typed.textContent = letters.slice(0, charIndex).join("");

                    if (charIndex < letters.length) {
                        window.setTimeout(tick, typeDelay);
                        return;
                    }

                    if (phrases.length === 1) {
                        return;
                    }

                    window.setTimeout(function () {
                        if (live) {
                            live.classList.add("is-fading");
                        }
                        window.setTimeout(startNext, fadeDelay);
                    }, holdDelay);
                };

                window.setTimeout(tick, 420);
            }
        }
    }

    document.querySelectorAll(".faq-item").forEach(function (item) {
        item.addEventListener("toggle", function () {
            if (!item.open) {
                return;
            }
            document.querySelectorAll(".faq-item").forEach(function (other) {
                if (other !== item) {
                    other.open = false;
                }
            });
        });
    });

    var videoCta = document.querySelector(".video-cta-action");
    var inlineVideos = Array.prototype.slice.call(document.querySelectorAll("video.hero-bg-video, video.video-player"));
    var videoEmbeds = Array.prototype.slice.call(document.querySelectorAll("iframe.hero-bg-embed, iframe.video-embed"));

    var playInlineVideo = function (el) {
        if (!el || el.tagName !== "VIDEO") {
            return;
        }

        el.muted = true;
        el.defaultMuted = true;
        el.setAttribute("playsinline", "");
        el.setAttribute("webkit-playsinline", "");
        el.playsInline = true;

        var playPromise = el.play();
        if (playPromise && typeof playPromise.catch === "function") {
            playPromise.catch(function () {});
        }
    };

    var playInlineVideos = function () {
        inlineVideos.forEach(playInlineVideo);
    };

    playInlineVideos();

    var reduceHeroVideoMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var heroVideoIsMobile = window.matchMedia && window.matchMedia("(max-width: 960px)").matches;

    document.querySelectorAll("video.hero-bg-video").forEach(function (el) {
        if (reduceHeroVideoMotion || heroVideoIsMobile) {
            el.pause();
            el.removeAttribute("autoplay");
            return;
        }

        if (el.dataset.fadeLoop === "1") {
            return;
        }

        el.dataset.fadeLoop = "1";
        el.removeAttribute("loop");
        el.loop = false;

        var fading = false;
        var fadeMs = 700;
        var parent = el.parentNode;
        var next = el.cloneNode(true);

        next.classList.add("is-fading");
        next.removeAttribute("autoplay");
        next.removeAttribute("poster");
        parent.appendChild(next);

        var current = el;
        var other = next;

        var applyFadeDuration = function () {
            var duration = current.duration || el.duration;
            if (isFinite(duration) && duration > 0 && duration < 1.5) {
                fadeMs = Math.max(200, Math.round(duration * 250));
            } else {
                fadeMs = 700;
            }
            el.style.setProperty("--hero-video-fade", fadeMs + "ms");
            next.style.setProperty("--hero-video-fade", fadeMs + "ms");
        };

        if (el.readyState >= 1) {
            applyFadeDuration();
        } else {
            el.addEventListener("loadedmetadata", applyFadeDuration);
        }

        var startFade = function () {
            if (fading) {
                return;
            }

            fading = true;
            applyFadeDuration();

            try {
                other.currentTime = 0;
            } catch (err) {}
            playInlineVideo(other);
            other.classList.remove("is-fading");
            current.classList.add("is-fading");

            window.setTimeout(function () {
                try {
                    current.pause();
                    current.currentTime = 0;
                } catch (err) {}

                var swap = current;
                current = other;
                other = swap;
                fading = false;
            }, fadeMs);
        };

        var onTimeUpdate = function (video) {
            return function () {
                if (video !== current || fading) {
                    return;
                }

                var duration = video.duration;
                if (!isFinite(duration) || duration <= 0) {
                    return;
                }

                if (duration - video.currentTime <= fadeMs / 1000) {
                    startFade();
                }
            };
        };

        el.addEventListener("timeupdate", onTimeUpdate(el));
        next.addEventListener("timeupdate", onTimeUpdate(next));
        el.addEventListener("ended", function () {
            if (el === current) {
                startFade();
            }
        });
        next.addEventListener("ended", function () {
            if (next === current) {
                startFade();
            }
        });
    });

    if (typeof IntersectionObserver === "function") {
        var mediaObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting && entry.target.tagName === "VIDEO") {
                    playInlineVideo(entry.target);
                }
            });
        }, {
            threshold: 0.2,
            rootMargin: "80px 0px 80px 0px"
        });

        inlineVideos.forEach(function (el) {
            mediaObserver.observe(el);
        });
    }

    ["touchstart", "click"].forEach(function (evt) {
        window.addEventListener(evt, function () {
            playInlineVideos();
            videoEmbeds.forEach(function (iframe) {
                var src = iframe.getAttribute("src") || "";
                if (!src || iframe.dataset.mobileReady === "1") {
                    return;
                }

                iframe.dataset.mobileReady = "1";
                iframe.src = src;
            });
        }, { once: true, passive: true });
    });

    if (videoCta) {
        var reveal = function () {
            videoCta.classList.add("is-visible");
        };
        var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (reduceMotion) {
            reveal();
        } else {
            window.setTimeout(reveal, 5000);
        }
    }

    var serviceButtons = document.querySelectorAll(".service-card-btn");

    if (serviceButtons.length) {
        var hoverMq = window.matchMedia("(hover: hover) and (pointer: fine)");
        var serviceCardsWrap = document.querySelector(".service-cards");

        var closeServiceCards = function (except) {
            serviceButtons.forEach(function (btn) {
                if (btn !== except) {
                    btn.setAttribute("aria-expanded", "false");
                }
            });
        };

        serviceButtons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                if (hoverMq.matches) {
                    closeServiceCards(btn);
                    btn.setAttribute("aria-expanded", "true");
                    return;
                }

                var willOpen = btn.getAttribute("aria-expanded") !== "true";
                closeServiceCards(btn);
                btn.setAttribute("aria-expanded", willOpen ? "true" : "false");
            });

            btn.addEventListener("mouseenter", function () {
                if (!hoverMq.matches) {
                    return;
                }

                closeServiceCards(btn);
                btn.setAttribute("aria-expanded", "true");
            });
        });

        if (serviceCardsWrap) {
            serviceCardsWrap.addEventListener("mouseleave", function () {
                if (hoverMq.matches) {
                    closeServiceCards();
                }
            });
        }

        document.addEventListener("click", function (event) {
            if (!event.target.closest(".service-card")) {
                closeServiceCards();
            }
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeServiceCards();
            }
        });
    }

    var caseDialogs = Array.prototype.slice.call(document.querySelectorAll(".case-dialog"));

    caseDialogs.forEach(function (dialog) {
        var openButton = document.querySelector('[data-case-open="' + dialog.id + '"]');
        var closeButton = dialog.querySelector("[data-case-close]");
        var dialogCta = dialog.querySelector(".case-dialog-cta");

        var closeDialog = function () {
            if (typeof dialog.resetCaseGallery === "function") {
                dialog.resetCaseGallery();
            }
            if (typeof dialog.close === "function") {
                dialog.close();
            } else {
                dialog.removeAttribute("open");
                document.body.classList.remove("has-case-dialog");
                if (openButton) {
                    openButton.focus();
                }
            }
        };

        if (openButton) {
            openButton.addEventListener("click", function () {
                if (typeof dialog.showModal === "function") {
                    dialog.showModal();
                } else {
                    dialog.setAttribute("open", "");
                }
                document.body.classList.add("has-case-dialog");
            });
        }

        if (closeButton) {
            closeButton.addEventListener("click", closeDialog);
        }

        if (dialogCta) {
            dialogCta.addEventListener("click", closeDialog);
        }

        dialog.addEventListener("click", function (event) {
            if (event.target === dialog) {
                closeDialog();
            }
        });

        dialog.addEventListener("close", function () {
            document.body.classList.remove("has-case-dialog");
            if (openButton) {
                openButton.focus();
            }
        });

        dialog.addEventListener("cancel", function () {
            document.body.classList.remove("has-case-dialog");
        });

        var gallery = dialog.querySelector("[data-case-gallery]");
        if (gallery) {
            var galleryImage = gallery.querySelector("[data-case-gallery-image]");
            var galleryBlur = gallery.querySelector("[data-case-gallery-blur]");
            var galleryVideo = gallery.querySelector("[data-case-gallery-video]");
            var galleryThumbs = Array.prototype.slice.call(gallery.querySelectorAll("[data-case-gallery-thumb]"));
            var galleryIndex = 0;

            var pauseGalleryVideo = function () {
                if (!galleryVideo) {
                    return;
                }
                galleryVideo.pause();
                galleryVideo.removeAttribute("src");
                galleryVideo.load();
                galleryVideo.hidden = true;
                gallery.classList.remove("is-showing-video");
            };

            var showGalleryPhoto = function (next) {
                if (!galleryThumbs.length || !galleryImage) {
                    return;
                }
                galleryIndex = (next + galleryThumbs.length) % galleryThumbs.length;
                var thumb = galleryThumbs[galleryIndex];
                var nextSrc = thumb.getAttribute("data-src");
                var nextType = thumb.getAttribute("data-type") || "image";
                if ("video" === nextType && galleryVideo) {
                    galleryImage.hidden = true;
                    gallery.classList.add("is-showing-video");
                    galleryVideo.hidden = false;
                    if (galleryVideo.getAttribute("src") !== nextSrc) {
                        galleryVideo.src = nextSrc;
                    }
                } else {
                    pauseGalleryVideo();
                    galleryImage.hidden = false;
                    galleryImage.src = nextSrc;
                    if (galleryBlur) {
                        galleryBlur.src = nextSrc;
                    }
                }
                galleryThumbs.forEach(function (item, thumbIndex) {
                    var active = thumbIndex === galleryIndex;
                    item.classList.toggle("is-active", active);
                    item.setAttribute("aria-selected", active ? "true" : "false");
                });
            };

            dialog.resetCaseGallery = function () {
                showGalleryPhoto(0);
            };

            dialog.addEventListener("close", function () {
                showGalleryPhoto(0);
            });

            galleryThumbs.forEach(function (thumb, thumbIndex) {
                thumb.addEventListener("click", function () {
                    showGalleryPhoto(thumbIndex);
                });
            });

            var galleryPrev = gallery.querySelector("[data-case-gallery-prev]");
            var galleryNext = gallery.querySelector("[data-case-gallery-next]");
            if (galleryPrev) {
                galleryPrev.addEventListener("click", function () {
                    showGalleryPhoto(galleryIndex - 1);
                });
            }
            if (galleryNext) {
                galleryNext.addEventListener("click", function () {
                    showGalleryPhoto(galleryIndex + 1);
                });
            }
        }
    });

    var casesRoot = document.querySelector("[data-cases-carousel]");
    if (casesRoot) {
        var casesTrack = casesRoot.querySelector(".cases-track");
        var casesPrev = casesRoot.querySelector("[data-cases-prev]");
        var casesNext = casesRoot.querySelector("[data-cases-next]");
        var casesReduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        var casesStep = function () {
            var card = casesTrack && casesTrack.querySelector(".case-card");
            if (!card) {
                return 0;
            }
            var styles = window.getComputedStyle(casesTrack);
            var gap = parseFloat(styles.columnGap || styles.gap) || 18;
            return card.getBoundingClientRect().width + gap;
        };

        var updateCasesNav = function () {
            if (!casesTrack || !casesPrev || !casesNext) {
                return;
            }
            var max = Math.max(0, casesTrack.scrollWidth - casesTrack.clientWidth - 2);
            var atStart = casesTrack.scrollLeft <= 2;
            var atEnd = casesTrack.scrollLeft >= max;
            casesPrev.disabled = atStart;
            casesNext.disabled = atEnd;
        };

        var scrollCases = function (direction) {
            if (!casesTrack) {
                return;
            }
            casesTrack.scrollBy({
                left: direction * casesStep(),
                behavior: casesReduce ? "auto" : "smooth"
            });
        };

        if (casesPrev) {
            casesPrev.addEventListener("click", function () {
                scrollCases(-1);
            });
        }

        if (casesNext) {
            casesNext.addEventListener("click", function () {
                scrollCases(1);
            });
        }

        if (casesTrack) {
            casesTrack.addEventListener("scroll", updateCasesNav, { passive: true });
            casesTrack.addEventListener("keydown", function (event) {
                if (event.key === "ArrowLeft") {
                    event.preventDefault();
                    scrollCases(-1);
                } else if (event.key === "ArrowRight") {
                    event.preventDefault();
                    scrollCases(1);
                }
            });
            window.addEventListener("resize", updateCasesNav);
            updateCasesNav();
        }
    }

    var testimonialsRoot = document.querySelector("[data-testimonials-carousel]");
    if (testimonialsRoot) {
        var testimonialsTrack = testimonialsRoot.querySelector(".testimonials-track");
        var testimonialsPrev = testimonialsRoot.querySelector("[data-testimonials-prev]");
        var testimonialsNext = testimonialsRoot.querySelector("[data-testimonials-next]");
        var testimonialsReduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        var testimonialsStep = function () {
            var card = testimonialsTrack && testimonialsTrack.querySelector(".testimonial-card");
            if (!card) {
                return 0;
            }
            var styles = window.getComputedStyle(testimonialsTrack);
            var gap = parseFloat(styles.columnGap || styles.gap) || 16;
            return card.getBoundingClientRect().width + gap;
        };

        var updateTestimonialsNav = function () {
            if (!testimonialsTrack || !testimonialsPrev || !testimonialsNext) {
                return;
            }
            var max = Math.max(0, testimonialsTrack.scrollWidth - testimonialsTrack.clientWidth - 2);
            var atStart = testimonialsTrack.scrollLeft <= 2;
            var atEnd = testimonialsTrack.scrollLeft >= max;
            testimonialsPrev.disabled = atStart;
            testimonialsNext.disabled = atEnd;
        };

        var scrollTestimonials = function (direction) {
            if (!testimonialsTrack) {
                return;
            }
            testimonialsTrack.scrollBy({
                left: direction * testimonialsStep(),
                behavior: testimonialsReduce ? "auto" : "smooth"
            });
        };

        if (testimonialsPrev) {
            testimonialsPrev.addEventListener("click", function () {
                scrollTestimonials(-1);
            });
        }

        if (testimonialsNext) {
            testimonialsNext.addEventListener("click", function () {
                scrollTestimonials(1);
            });
        }

        if (testimonialsTrack) {
            testimonialsTrack.addEventListener("scroll", updateTestimonialsNav, { passive: true });
            testimonialsTrack.addEventListener("keydown", function (event) {
                if (event.key === "ArrowLeft") {
                    event.preventDefault();
                    scrollTestimonials(-1);
                } else if (event.key === "ArrowRight") {
                    event.preventDefault();
                    scrollTestimonials(1);
                }
            });
            window.addEventListener("resize", updateTestimonialsNav);
            updateTestimonialsNav();
        }
    }

    document.querySelectorAll(".about-body").forEach(function (body) {
        var text = body.querySelector(".about-body-text");
        var btn = body.querySelector(".about-more");
        if (!text || !btn) {
            return;
        }

        body.classList.add("is-collapsible");
        if (text.scrollHeight <= text.clientHeight + 2) {
            body.classList.remove("is-collapsible");
            return;
        }

        var labelMore = btn.getAttribute("data-more") || "Ler mais";
        var labelLess = btn.getAttribute("data-less") || "Ler menos";

        btn.addEventListener("click", function () {
            var expanded = body.classList.toggle("is-expanded");
            btn.setAttribute("aria-expanded", expanded ? "true" : "false");
            btn.textContent = expanded ? labelLess : labelMore;
        });
    });

    var processRoot = document.querySelector("[data-process]");

    if (processRoot) {
        var svg = processRoot.querySelector(".process-svg");
        var steps = Array.prototype.slice.call(processRoot.querySelectorAll(".process-step"));
        var triggers = steps.map(function (step) {
            return step.querySelector(".process-trigger");
        });
        var track = svg && svg.querySelector(".process-path-track");
        var progress = svg && svg.querySelector(".process-path-progress");
        var links = svg && svg.querySelector(".process-links");
        var head = svg && svg.querySelector(".process-path-head");
        var ns = "http://www.w3.org/2000/svg";
        var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        var processMobileMq = window.matchMedia && window.matchMedia("(max-width: 960px)");
        var active = processMobileMq && processMobileMq.matches ? -1 : 0;

        processRoot.classList.add("is-enhanced");

        var pointOf = function (step) {
            var node = step.querySelector(".process-node");
            var rootRect = processRoot.getBoundingClientRect();
            var rect = node.getBoundingClientRect();
            return {
                x: rect.left + rect.width / 2 - rootRect.left,
                y: rect.top + rect.height / 2 - rootRect.top,
                r: rect.width / 2
            };
        };

        var buildPath = function (points) {
            if (points.length < 2) {
                return "";
            }

            var d = "M " + points[0].x.toFixed(1) + " " + points[0].y.toFixed(1);

            for (var i = 1; i < points.length; i++) {
                var from = points[i - 1];
                var to = points[i];
                var dx = Math.abs(to.x - from.x);
                var dy = Math.abs(to.y - from.y);

                if (dx > 28 && dy > 28) {
                    var midX = (from.x + to.x) / 2;
                    d += " L " + midX.toFixed(1) + " " + from.y.toFixed(1);
                    d += " L " + midX.toFixed(1) + " " + to.y.toFixed(1);
                    d += " L " + to.x.toFixed(1) + " " + to.y.toFixed(1);
                } else {
                    d += " L " + to.x.toFixed(1) + " " + to.y.toFixed(1);
                }
            }

            return d;
        };

        var svgEl = function (name, attrs) {
            var el = document.createElementNS(ns, name);
            Object.keys(attrs).forEach(function (key) {
                el.setAttribute(key, attrs[key]);
            });
            return el;
        };

        var drawLinks = function (points, horizontal) {
            if (!links) {
                return;
            }

            links.textContent = "";

            points.forEach(function (point, index) {
                var on = index <= active ? " is-on" : "";
                var tick = 13;
                var bar = 7;

                if (horizontal) {
                    var top = point.y - point.r - 1;
                    links.appendChild(svgEl("line", {
                        x1: point.x,
                        y1: top,
                        x2: point.x,
                        y2: top - tick,
                        class: on.trim()
                    }));
                    links.appendChild(svgEl("line", {
                        x1: point.x - bar,
                        y1: top - tick,
                        x2: point.x + bar,
                        y2: top - tick,
                        class: on.trim()
                    }));
                } else {
                    var left = point.x - point.r - 1;
                    links.appendChild(svgEl("line", {
                        x1: left,
                        y1: point.y,
                        x2: left - tick,
                        y2: point.y,
                        class: on.trim()
                    }));
                    links.appendChild(svgEl("line", {
                        x1: left - tick,
                        y1: point.y - bar,
                        x2: left - tick,
                        y2: point.y + bar,
                        class: on.trim()
                    }));
                }
            });

            for (var i = 0; i < points.length - 1; i++) {
                var a = points[i];
                var b = points[i + 1];
                links.appendChild(svgEl("circle", {
                    cx: ((a.x + b.x) / 2).toFixed(1),
                    cy: ((a.y + b.y) / 2).toFixed(1),
                    r: 3.5,
                    class: i < active ? "is-on" : ""
                }));
            }
        };

        var draw = function (animate) {
            if (!svg || !track || !progress || !head) {
                return;
            }

            var points = steps.map(pointOf);
            var width = processRoot.clientWidth;
            var height = processRoot.clientHeight;
            var path = buildPath(points);

            svg.setAttribute("viewBox", "0 0 " + width + " " + height);
            track.setAttribute("d", path);
            progress.setAttribute("d", path);

            var length = 0;
            try {
                length = progress.getTotalLength();
            } catch (err) {
                length = 0;
            }

            var ratio = active < 0 ? 0 : (steps.length > 1 ? active / (steps.length - 1) : 1);
            var drawn = length * ratio;
            var horizontal = points.length > 1 && Math.abs(points[0].y - points[points.length - 1].y) < 48;

            if (!animate || reduceMotion) {
                progress.style.transition = "none";
            } else {
                progress.style.transition = "";
            }

            progress.style.strokeDasharray = String(Math.max(length, 1));
            progress.style.strokeDashoffset = String(Math.max(length - drawn, 0));

            if (length && active > 0) {
                var at = progress.getPointAtLength(drawn);
                head.setAttribute("cx", at.x);
                head.setAttribute("cy", at.y);
                head.style.display = "block";
            } else {
                head.style.display = "none";
            }

            drawLinks(points, horizontal);

            if (!animate || reduceMotion) {
                void progress.getBoundingClientRect();
                progress.style.transition = "";
            }
        };

        var setActive = function (index, fromKeyboard) {
            active = index < 0 ? -1 : Math.max(0, Math.min(steps.length - 1, index));

            steps.forEach(function (step, i) {
                var selected = i === active;
                var trigger = triggers[i];
                var copy = step.querySelector(".process-copy");

                step.classList.toggle("is-active", selected);
                step.classList.toggle("is-done", i < active);
                trigger.setAttribute("aria-expanded", selected ? "true" : "false");

                if (selected) {
                    trigger.setAttribute("aria-current", "step");
                } else {
                    trigger.removeAttribute("aria-current");
                }

                if (copy) {
                    copy.hidden = !selected;
                }
            });

            window.requestAnimationFrame(function () {
                draw(true);
            });

            if (fromKeyboard && active >= 0 && triggers[active]) {
                triggers[active].focus();
            }
        };

        triggers.forEach(function (btn, i) {
            btn.addEventListener("click", function () {
                var canCollapse = processMobileMq && processMobileMq.matches && active === i;
                setActive(canCollapse ? -1 : i);
            });

            btn.addEventListener("keydown", function (event) {
                if (event.key === "ArrowRight" || event.key === "ArrowDown") {
                    event.preventDefault();
                    setActive(i + 1, true);
                } else if (event.key === "ArrowLeft" || event.key === "ArrowUp") {
                    event.preventDefault();
                    setActive(i - 1, true);
                } else if (event.key === "Home") {
                    event.preventDefault();
                    setActive(0, true);
                } else if (event.key === "End") {
                    event.preventDefault();
                    setActive(steps.length - 1, true);
                }
            });
        });

        if (processMobileMq) {
            var onProcessBreakpointChange = function (event) {
                setActive(event.matches ? -1 : (active >= 0 ? active : 0));
            };

            if (typeof processMobileMq.addEventListener === "function") {
                processMobileMq.addEventListener("change", onProcessBreakpointChange);
            } else if (typeof processMobileMq.addListener === "function") {
                processMobileMq.addListener(onProcessBreakpointChange);
            }
        }

        if (typeof ResizeObserver === "function") {
            var observer = new ResizeObserver(function () {
                draw(false);
            });
            observer.observe(processRoot);
        } else {
            window.addEventListener("resize", function () {
                draw(false);
            });
        }

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(function () {
                draw(false);
            });
        }

        setActive(active);
    }

    document.querySelectorAll("[data-monitor-slider]").forEach(function (root) {
        var slides = Array.prototype.slice.call(root.querySelectorAll(".monitor-slide"));
        var tabs = Array.prototype.slice.call(root.querySelectorAll(".monitor-tab"));

        if (slides.length < 2) {
            return;
        }

        var active = 0;
        var timer = null;
        var delay = 5000;
        var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        var setActive = function (index) {
            active = (index + slides.length) % slides.length;

            slides.forEach(function (slide, i) {
                var on = i === active;
                slide.classList.toggle("is-active", on);
                slide.setAttribute("aria-hidden", on ? "false" : "true");
            });

            tabs.forEach(function (tab, i) {
                var on = i === active;
                tab.classList.toggle("is-active", on);
                tab.setAttribute("aria-selected", on ? "true" : "false");
            });
        };

        var stop = function () {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        var play = function () {
            stop();
            if (reduceMotion) {
                return;
            }
            timer = window.setInterval(function () {
                setActive(active + 1);
            }, delay);
        };

        tabs.forEach(function (tab, i) {
            tab.addEventListener("click", function () {
                setActive(i);
                play();
            });
        });

        root.addEventListener("mouseenter", stop);
        root.addEventListener("mouseleave", play);
        root.addEventListener("focusin", stop);
        root.addEventListener("focusout", function (event) {
            if (!root.contains(event.relatedTarget)) {
                play();
            }
        });

        var startX = null;
        root.addEventListener("touchstart", function (event) {
            startX = event.changedTouches[0].clientX;
            stop();
        }, { passive: true });
        root.addEventListener("touchend", function (event) {
            if (null === startX) {
                return;
            }
            var dx = event.changedTouches[0].clientX - startX;
            startX = null;
            if (Math.abs(dx) > 40) {
                setActive(active + (dx < 0 ? 1 : -1));
            }
            play();
        }, { passive: true });

        play();
    });

    var statsRoot = document.querySelector("[data-stats]");

    if (statsRoot) {
        var counters = Array.prototype.slice.call(statsRoot.querySelectorAll(".stat-count"));
        var reduceStatsMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        var formatCount = function (value, suffix) {
            return String(Math.round(value)) + (suffix || "");
        };

        var countUp = function (el, delay) {
            var target = parseFloat(el.getAttribute("data-count") || "0");
            var suffix = el.getAttribute("data-suffix") || "";
            var duration = target >= 100 ? 1600 : 1100;

            if (!isFinite(target)) {
                return;
            }

            window.setTimeout(function () {
                var start = null;
                var step = function (now) {
                    if (start === null) {
                        start = now;
                    }

                    var progress = Math.min((now - start) / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = formatCount(target * eased, suffix);

                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    } else {
                        el.textContent = formatCount(target, suffix);
                    }
                };

                window.requestAnimationFrame(step);
            }, delay);
        };

        var playStats = function () {
            if (statsRoot.classList.contains("is-in")) {
                return;
            }

            statsRoot.classList.add("is-in");

            if (reduceStatsMotion) {
                return;
            }

            counters.forEach(function (el, index) {
                var suffix = el.getAttribute("data-suffix") || "";
                el.textContent = formatCount(0, suffix);
                countUp(el, 180 + index * 120);
            });
        };

        if (reduceStatsMotion) {
            statsRoot.classList.add("is-in");
        } else if (typeof IntersectionObserver === "function") {
            var statsObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        playStats();
                        observer.disconnect();
                    }
                });
            }, {
                threshold: 0.35,
                rootMargin: "0px 0px -8% 0px"
            });

            statsObserver.observe(statsRoot);
        } else {
            playStats();
        }
    }

    var revealNodes = Array.prototype.slice.call(document.querySelectorAll("[data-reveal]"));

    if (revealNodes.length) {
        var reduceRevealMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        var staggerReveal = function (root) {
            var items = Array.prototype.slice.call(root.querySelectorAll("[data-reveal-item]"));
            var step = items.length > 6 ? 0.07 : 0.1;

            items.forEach(function (el, index) {
                el.style.setProperty("--reveal-delay", (index * step).toFixed(2) + "s");
            });

            return items.length;
        };

        var playReveal = function (root) {
            if (root.classList.contains("is-in")) {
                return;
            }

            var count = staggerReveal(root);
            root.classList.add("is-in");
            window.setTimeout(function () {
                root.classList.add("is-shown");
                root.classList.remove("is-ready");
            }, 720 + count * (count > 6 ? 70 : 100));
        };

        if (reduceRevealMotion) {
            revealNodes.forEach(function (root) {
                root.classList.add("is-shown");
                root.classList.remove("is-ready");
            });
        } else if (typeof IntersectionObserver === "function") {
            var revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        playReveal(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: "0px 0px 10% 0px"
            });

            revealNodes.forEach(function (root) {
                revealObserver.observe(root);
            });
        } else {
            revealNodes.forEach(playReveal);
        }
    }
})();
