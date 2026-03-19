/**
 * Portfolio (Project) block editor: ensure default template is visible
 * when content is empty so layout matches the front-end. Runs defensively
 * so it never breaks the Visual editor.
 */
(function () {
    'use strict';

    function run() {
        try {
            if (typeof wp === 'undefined' || !wp.domReady || !wp.blocks || !wp.data) {
                return;
            }
            var editorSelect = wp.data.select('core/editor');
            var blockEditorSelect = wp.data.select('core/block-editor');
            var blockEditorDispatch = wp.data.dispatch('core/block-editor');
            if (!editorSelect || !blockEditorSelect || !blockEditorDispatch) {
                return;
            }
            if (editorSelect.getCurrentPostType && editorSelect.getCurrentPostType() !== 'portfolio') {
                return;
            }

            var GALLERY_NOTE = '<strong>Gallery:</strong> Add images/videos in the <strong>Project Gallery</strong> panel on the right.';

            /** Only treat as empty when there are zero blocks. Never reset when user has any blocks (avoids overwriting title/description). */
            function isContentEmpty(blocks) {
                return !blocks || blocks.length === 0;
            }

            function getDefaultTemplate() {
                try {
                    return [
                        wp.blocks.createBlock('core/post-title', { level: 1 }),
                        wp.blocks.createBlock('core/paragraph', {
                            placeholder: 'Project description (appears below tags, above main image)…'
                        }),
                        wp.blocks.createBlock('core/post-featured-image', { align: 'wide' }),
                        wp.blocks.createBlock('core/paragraph', {
                            content: GALLERY_NOTE,
                            placeholder: ''
                        })
                    ];
                } catch (e) {
                    return null;
                }
            }

            function applyDefaultTemplate() {
                try {
                    var blocks = blockEditorSelect.getBlocks && blockEditorSelect.getBlocks();
                    if (!isContentEmpty(blocks)) return;
                    var template = getDefaultTemplate();
                    if (!template || !Array.isArray(template)) return;
                    if (blockEditorDispatch.resetBlocks) {
                        blockEditorDispatch.resetBlocks(template);
                    }
                } catch (err) {
                    // Never break the editor
                }
            }

            function whenReady() {
                try {
                    if (editorSelect.isPostReady && !editorSelect.isPostReady()) {
                        var unsub = wp.data.subscribe(function () {
                            try {
                                if (editorSelect.isPostReady && editorSelect.isPostReady()) {
                                    unsub();
                                    setTimeout(applyDefaultTemplate, 100);
                                }
                            } catch (e) {}
                        });
                        return;
                    }
                    setTimeout(applyDefaultTemplate, 100);
                } catch (e) {}
            }

            wp.domReady(function () {
                setTimeout(whenReady, 200);
            });
        } catch (e) {
            // Do not break the Visual editor
        }
    }

    run();
})();
