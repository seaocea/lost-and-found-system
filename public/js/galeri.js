// Galeri Lightbox - Fitur Geser Seperti Shopee
class GaleriLightbox {
    constructor() {
        this.currentIndex = 0;
        this.items = [];
        this.isOpen = false;
        this.startX = 0;
        this.isDragging = false;
        this.currentTranslate = 0;
        
        this.createDOM();
        this.bindEvents();
    }

    createDOM() {
        if (document.querySelector('.galeri-lightbox')) return;

        var html = '';
        html += '<div class="galeri-lightbox" id="galeriLightbox">';
        html += '<button class="close-btn" id="galeriClose">&times;</button>';
        html += '<div class="counter" id="galeriCounter">1 / 1</div>';
        html += '<button class="nav-btn prev" id="galeriPrev">&#8249;</button>';
        html += '<button class="nav-btn next" id="galeriNext">&#8250;</button>';
        html += '<div class="slide-container" id="galeriContainer">';
        html += '<div class="slide-track" id="galeriTrack"></div>';
        html += '</div>';
        html += '<div class="dots-container" id="galeriDots"></div>';
        html += '<div class="slide-info" id="galeriInfo">';
        html += '<span class="file-name" id="galeriFileName">File</span>';
        html += '<span class="file-type" id="galeriFileType">(foto)</span>';
        html += '</div>';
        html += '</div>';
        
        document.body.insertAdjacentHTML('beforeend', html);
        
        this.lightbox = document.getElementById('galeriLightbox');
        this.track = document.getElementById('galeriTrack');
        this.counter = document.getElementById('galeriCounter');
        this.dots = document.getElementById('galeriDots');
        this.info = document.getElementById('galeriInfo');
        this.fileName = document.getElementById('galeriFileName');
        this.fileType = document.getElementById('galeriFileType');
        this.closeBtn = document.getElementById('galeriClose');
        this.prevBtn = document.getElementById('galeriPrev');
        this.nextBtn = document.getElementById('galeriNext');
        this.container = document.getElementById('galeriContainer');
    }

    bindEvents() {
        var self = this;
        
        this.closeBtn.addEventListener('click', function() {
            self.close();
        });
        
        this.prevBtn.addEventListener('click', function() {
            self.prev();
        });
        
        this.nextBtn.addEventListener('click', function() {
            self.next();
        });
        
        document.addEventListener('keydown', function(e) {
            if (!self.isOpen) return;
            if (e.key === 'Escape') self.close();
            if (e.key === 'ArrowLeft') self.prev();
            if (e.key === 'ArrowRight') self.next();
        });

        this.container.addEventListener('touchstart', function(e) {
            self.startX = e.touches[0].clientX;
            self.isDragging = true;
            self.track.style.transition = 'none';
        }, { passive: true });

        this.container.addEventListener('touchmove', function(e) {
            if (!self.isDragging) return;
            var diff = e.touches[0].clientX - self.startX;
            var currentTranslate = -self.currentIndex * window.innerWidth + diff;
            self.track.style.transform = 'translateX(' + currentTranslate + 'px)';
            self.currentTranslate = currentTranslate;
        }, { passive: true });

        this.container.addEventListener('touchend', function(e) {
            if (!self.isDragging) return;
            self.isDragging = false;
            self.track.style.transition = 'transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            
            var diff = self.currentTranslate - (-self.currentIndex * window.innerWidth);
            var threshold = window.innerWidth * 0.15;
            
            if (diff < -threshold && self.currentIndex < self.items.length - 1) {
                self.goTo(self.currentIndex + 1);
            } else if (diff > threshold && self.currentIndex > 0) {
                self.goTo(self.currentIndex - 1);
            } else {
                self.goTo(self.currentIndex);
            }
        }, { passive: true });

        this.container.addEventListener('mousedown', function(e) {
            self.startX = e.clientX;
            self.isDragging = true;
            self.track.style.transition = 'none';
            e.preventDefault();
        });

        this.container.addEventListener('mousemove', function(e) {
            if (!self.isDragging) return;
            var diff = e.clientX - self.startX;
            var currentTranslate = -self.currentIndex * window.innerWidth + diff;
            self.track.style.transform = 'translateX(' + currentTranslate + 'px)';
            self.currentTranslate = currentTranslate;
        });

        this.container.addEventListener('mouseup', function(e) {
            if (!self.isDragging) return;
            self.isDragging = false;
            self.track.style.transition = 'transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            
            var diff = self.currentTranslate - (-self.currentIndex * window.innerWidth);
            var threshold = window.innerWidth * 0.15;
            
            if (diff < -threshold && self.currentIndex < self.items.length - 1) {
                self.goTo(self.currentIndex + 1);
            } else if (diff > threshold && self.currentIndex > 0) {
                self.goTo(self.currentIndex - 1);
            } else {
                self.goTo(self.currentIndex);
            }
        });

        this.container.addEventListener('mouseleave', function() {
            if (self.isDragging) {
                self.isDragging = false;
                self.track.style.transition = 'transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                self.goTo(self.currentIndex);
            }
        });

        window.addEventListener('resize', function() {
            if (self.isOpen) {
                self.goTo(self.currentIndex);
            }
        });
    }

    open(items, index) {
        if (!items || items.length === 0) return;
        
        index = index || 0;
        this.items = items;
        this.currentIndex = Math.min(index, items.length - 1);
        this.isOpen = true;
        
        this.render();
        this.goTo(this.currentIndex, true);
        
        this.lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    close() {
        this.isOpen = false;
        this.lightbox.classList.remove('active');
        document.body.style.overflow = '';
        this.track.innerHTML = '';
    }

    render() {
        var self = this;
        this.track.innerHTML = '';
        
        this.items.forEach(function(item) {
            var slide = document.createElement('div');
            slide.className = 'slide';
            
            var isVideo = item.type === 'video';
            var media = document.createElement(isVideo ? 'video' : 'img');
            
            if (isVideo) {
                media.controls = true;
                media.preload = 'metadata';
                media.playsInline = true;
                var source = document.createElement('source');
                source.src = item.url;
                source.type = 'video/mp4';
                media.appendChild(source);
            } else {
                media.src = item.url;
                media.alt = item.name || 'Gambar';
                media.loading = 'lazy';
            }
            
            slide.appendChild(media);
            self.track.appendChild(slide);
        });

        this.dots.innerHTML = '';
        this.items.forEach(function(_, i) {
            var dot = document.createElement('button');
            dot.className = 'dot';
            if (i === self.currentIndex) {
                dot.classList.add('active');
            }
            dot.addEventListener('click', function() {
                self.goTo(i);
            });
            self.dots.appendChild(dot);
        });

        this.updateInfo();
    }

    goTo(index, instant) {
        instant = instant || false;
        
        if (index < 0) index = 0;
        if (index >= this.items.length) index = this.items.length - 1;
        
        this.currentIndex = index;
        
        if (instant) {
            this.track.style.transition = 'none';
        } else {
            this.track.style.transition = 'transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        }
        
        var translateX = -index * window.innerWidth;
        this.track.style.transform = 'translateX(' + translateX + 'px)';
        this.currentTranslate = translateX;
        
        this.counter.textContent = (index + 1) + ' / ' + this.items.length;
        
        var dots = document.querySelectorAll('#galeriDots .dot');
        dots.forEach(function(dot, i) {
            if (i === index) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
        
        this.updateInfo();
    }

    prev() {
        if (this.currentIndex > 0) {
            this.goTo(this.currentIndex - 1);
        }
    }

    next() {
        if (this.currentIndex < this.items.length - 1) {
            this.goTo(this.currentIndex + 1);
        }
    }

    updateInfo() {
        var item = this.items[this.currentIndex];
        if (item) {
            var name = item.name || 'File';
            var type = item.type === 'video' ? 'video' : 'foto';
            this.fileName.textContent = name;
            this.fileType.textContent = '(' + type + ')';
        }
    }
}

var galeriLightbox = new GaleriLightbox();

function bukaGaleri(files, index) {
    index = index || 0;
    galeriLightbox.open(files, index);
}

function initGaleri() {
    var containers = document.querySelectorAll('.galeri-container');
    containers.forEach(function(container) {
        var items = [];
        var thumbnails = container.querySelectorAll('.galeri-thumbnail');
        
        thumbnails.forEach(function(thumb) {
            var url = thumb.dataset.url || thumb.src;
            var isVideo = thumb.dataset.type === 'video' || 
                           (url && (url.includes('.mp4') || url.includes('.mov') || url.includes('.avi') || url.includes('.webm')));
            var name = thumb.dataset.name || '';
            
            items.push({
                url: url,
                type: isVideo ? 'video' : 'image',
                name: name
            });
        });
        
        thumbnails.forEach(function(thumb, index) {
            thumb.addEventListener('click', function(e) {
                e.preventDefault();
                bukaGaleri(items, index);
            });
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    initGaleri();
});