/**
 * Page editor: ensure at least one block loads when content is empty
 * Fixes blank editor on pages (e.g. Press and publications) so the editor works.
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
            if (editorSelect.getCurrentPostType && editorSelect.getCurrentPostType() !== 'page') {
                return;
            }

            function isContentEmpty(blocks) {
                if (!blocks || blocks.length === 0) return true;
                if (blocks.length === 1) {
                    var b = blocks[0];
                    if (b && (b.name === 'core/freeform' || b.name === 'core/html')) return true;
                    if (b && b.name === 'core/paragraph') {
                        var c = b.attributes && b.attributes.content;
                        return !c || String(c).trim() === '';
                    }
                }
                return false;
            }

            function applyDefaultBlock() {
                try {
                    var blocks = blockEditorSelect.getBlocks && blockEditorSelect.getBlocks();
                    if (!isContentEmpty(blocks)) return;
                    var defaultBlock = wp.blocks.createBlock('core/paragraph', {
                        placeholder: 'Add your content here…'
                    });
                    if (defaultBlock && blockEditorDispatch.resetBlocks) {
                        blockEditorDispatch.resetBlocks([defaultBlock]);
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
                                    setTimeout(applyDefaultBlock, 100);
                                }
                            } catch (e) {}
                        });
                        return;
                    }
                    setTimeout(applyDefaultBlock, 100);
                } catch (e) {}
            }

            wp.domReady(function () {
                setTimeout(whenReady, 200);
            });
        } catch (e) {
            // Do not break the editor
        }
    }

    run();
})();
