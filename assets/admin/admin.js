/**
 * Image Slider Admin JavaScript
 * Uses WordPress Media Library for image selection
 */
(function() {
    'use strict';

    var ImageSliderAdmin = {
        mediaFrame: null,
        draggedItem: null,

        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            // Create gallery form
            document.addEventListener('submit', this.handleFormSubmit.bind(this));

            // Delete gallery
            document.addEventListener('click', this.handleClick.bind(this));

            // Delete image
            document.addEventListener('click', this.handleClick.bind(this));
        },

        handleFormSubmit: function(e) {
            var form = e.target;

            if (form.id === 'image-slider-create-form') {
                e.preventDefault();
                this.createGallery(form);
            }

            if (form.id === 'gallery-settings-form') {
                e.preventDefault();
                this.updateGalleryName();
            }

            if (form.id === 'timer-settings-form') {
                e.preventDefault();
                this.saveTimerSettings();
            }
        },

        handleClick: function(e) {
            var target = e.target;

            // Delete gallery
            if (target.classList.contains('image-slider-delete-gallery')) {
                this.deleteGallery(target);
                return;
            }

            // Copy shortcode
            if (target.classList.contains('image-slider-copy-btn') || target.id === 'copy-shortcode') {
                this.copyShortcode(target);
                return;
            }

            // Open Media Library
            if (target.id === 'add-images-btn' || target.closest('#add-images-btn')) {
                this.openMediaLibrary();
                return;
            }

            // Delete image
            if (target.classList.contains('image-slider-delete-image')) {
                this.deleteImage(target);
                return;
            }
        },

        openMediaLibrary: function() {
            var galleryId = document.getElementById('image-slider-edit')?.dataset.galleryId;

            if (this.mediaFrame) {
                this.mediaFrame.open();
                return;
            }

            var self = this;

            this.mediaFrame = wp.media({
                title: 'Select Images',
                button: {
                    text: 'Add to Gallery'
                },
                multiple: true,
                library: {
                    type: 'image'
                }
            });

            this.mediaFrame.on('select', function() {
                var selection = self.mediaFrame.state().get('selection');
                var attachmentIds = [];

                selection.forEach(function(attachment) {
                    attachmentIds.push(attachment.id);
                });

                if (attachmentIds.length > 0) {
                    self.addImagesToGallery(attachmentIds, galleryId);
                }
            });

            this.mediaFrame.open();
        },

        addImagesToGallery: function(attachmentIds, galleryId) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', this.ajaxUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        alert('Parse error');
                        return;
                    }

                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.data.message || 'Error');
                    }
                }
            };

            xhr.send('action=image_slider_add_images&nonce=' + this.nonce + '&gallery_id=' + galleryId + '&attachment_ids=' + attachmentIds.join(','));
        },

        createGallery: function(form) {
            var btn = form.querySelector('button[type="submit"]');
            var nameInput = form.querySelector('#gallery-name');
            var name = nameInput.value;

            btn.disabled = true;
            btn.textContent = this.strings.saving || 'Creating...';

            var xhr = new XMLHttpRequest();
            xhr.open('POST', this.ajaxUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        alert('Parse error');
                        btn.disabled = false;
                        return;
                    }

                    if (response.success) {
                        window.location.href = 'admin.php?page=image-slider&action=edit&id=' + response.data.gallery_id;
                    } else {
                        alert(response.data.message || 'Error');
                        btn.disabled = false;
                    }
                }
            };

            xhr.send('action=image_slider_create_gallery&nonce=' + this.nonce + '&name=' + encodeURIComponent(name));
        },

        deleteGallery: function(btn) {
            var galleryId = btn.dataset.galleryId;

            if (!confirm(this.strings.confirmDelete || 'Delete this gallery?')) {
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open('POST', this.ajaxUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        return;
                    }

                    if (response.success) {
                        var row = btn.closest('tr');
                        if (row) {
                            row.style.opacity = '0';
                            setTimeout(function() {
                                row.remove();
                            }, 300);
                        }
                    }
                }
            };

            xhr.send('action=image_slider_delete_gallery&nonce=' + this.nonce + '&gallery_id=' + galleryId);
        },

        copyShortcode: function(btn) {
            var shortcode = btn.dataset.shortcode || document.getElementById('gallery-shortcode')?.textContent;
            if (!shortcode) {
                return;
            }

            var originalText = btn.textContent;
            var success = this.fallbackCopyToClipboard(shortcode);

            if (success) {
                btn.textContent = 'Copied!';
                setTimeout(function() {
                    btn.textContent = originalText;
                }, 1500);
            }
        },

        fallbackCopyToClipboard: function(text) {
            var textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';
            textarea.style.left = '-9999px';
            textarea.style.top = '0';
            textarea.setAttribute('readonly', '');
            document.body.appendChild(textarea);
            textarea.select();
            textarea.setSelectionRange(0, 99999);

            var success = false;
            try {
                success = document.execCommand('copy');
            } catch (err) {
                success = false;
            }

            document.body.removeChild(textarea);
            return success;
        },

        deleteImage: function(btn) {
            var imageId = btn.dataset.imageId;
            var galleryId = document.getElementById('image-slider-edit')?.dataset.galleryId;
            var item = btn.closest('.image-slider-image-item');

            if (!confirm(this.strings.confirmDelete || 'Delete this image?')) {
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open('POST', this.ajaxUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        return;
                    }

                    if (response.success && item) {
                        item.style.opacity = '0';
                        setTimeout(function() {
                            item.remove();
                        }, 300);
                    }
                }
            };

            xhr.send('action=image_slider_delete_image&nonce=' + this.nonce + '&gallery_id=' + galleryId + '&image_id=' + imageId);
        },

        updateGalleryName: function() {
            var galleryId = document.getElementById('image-slider-edit')?.dataset.galleryId;
            var name = document.getElementById('gallery-name-input')?.value;

            var xhr = new XMLHttpRequest();
            xhr.open('POST', this.ajaxUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        return;
                    }

                    if (response.success) {
                        var shortcodeEl = document.getElementById('gallery-shortcode');
                        if (shortcodeEl) {
                            shortcodeEl.textContent = '[image-gallery id=' + galleryId + ']';
                        }
                        alert(this.strings.saved || 'Saved!');
                    }
                }
            }.bind(this);

            xhr.send('action=image_slider_update_gallery&nonce=' + this.nonce + '&gallery_id=' + galleryId + '&name=' + encodeURIComponent(name));
        },

        saveTimerSettings: function() {
            var galleryId = document.getElementById('image-slider-edit')?.dataset.galleryId;
            var timerDuration = document.getElementById('timer-duration')?.value;
            var transitionSpeed = document.getElementById('transition-speed')?.value;

            var xhr = new XMLHttpRequest();
            xhr.open('POST', this.ajaxUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        return;
                    }

                    if (response.success) {
                        alert(this.strings.saved || 'Saved!');
                    }
                }
            }.bind(this);

            xhr.send('action=image_slider_save_settings&nonce=' + this.nonce + '&timer_duration=' + timerDuration + '&transition_speed=' + transitionSpeed);
        }
    };

    // Initialize sortable when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof imageSliderAdmin !== 'undefined') {
            ImageSliderAdmin.ajaxUrl = imageSliderAdmin.ajaxUrl;
            ImageSliderAdmin.nonce = imageSliderAdmin.nonce;
            ImageSliderAdmin.strings = imageSliderAdmin.strings;
        }
        ImageSliderAdmin.init();

        // Initialize sortable for image reordering
        var grid = document.getElementById('images-grid');
        if (grid) {
            initSortable(grid);
        }
    });

    function initSortable(grid) {
        var galleryId = document.getElementById('image-slider-edit')?.dataset.galleryId;
        var items = grid.querySelectorAll('.image-slider-image-item');

        items.forEach(function(item) {
            item.setAttribute('draggable', 'true');

            item.addEventListener('dragstart', function(e) {
                this.draggedItem = item;
                item.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
            });

            item.addEventListener('dragend', function() {
                item.classList.remove('dragging');
                this.draggedItem = null;
                saveImageOrder(galleryId);
            }.bind(this));

            item.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                var afterElement = getDragAfterElement(grid, e.clientY);
                if (afterElement === null) {
                    grid.appendChild(item);
                } else {
                    grid.insertBefore(item, afterElement);
                }
            });

        }.bind(ImageSliderAdmin));
    }

    function getDragAfterElement(container, y) {
        var draggableElements = Array.prototype.slice.call(
            container.querySelectorAll('.image-slider-image-item:not(.dragging)')
        );

        return draggableElements.reduce(function(closest, child) {
            var box = child.getBoundingClientRect();
            var offset = y - box.top - box.height / 2;
            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    function saveImageOrder(galleryId) {
        var grid = document.getElementById('images-grid');
        if (!grid) return;

        var order = [];
        grid.querySelectorAll('.image-slider-image-item').forEach(function(item) {
            order.push(item.dataset.imageId);
        });

        var xhr = new XMLHttpRequest();
        xhr.open('POST', imageSliderAdmin.ajaxUrl, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.send('action=image_slider_reorder&nonce=' + imageSliderAdmin.nonce + '&gallery_id=' + galleryId + '&order=' + order.join(','));
    }

})();
