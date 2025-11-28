( function ( wp ) {
    const { domReady } = wp;

    domReady( function () {
        const adminBarMenu = document.getElementById( 'wp-admin-bar-jules-admin-bar-menu' );
        const modal = document.getElementById( 'jules-modal' );
        const pluginEditorModal = document.getElementById( 'jules-plugin-editor-modal' );

        if ( adminBarMenu ) {
            adminBarMenu.addEventListener( 'click', () => {
                if ( modal ) {
                    modal.style.display = 'block';
                }
            } );
        }

        if ( modal ) {
            const closeButton = modal.querySelector( '.jules-modal-close' );
            closeButton.addEventListener( 'click', () => {
                modal.style.display = 'none';
            } );
        }

        if ( pluginEditorModal ) {
            const closeButton = pluginEditorModal.querySelector( '.jules-modal-close' );
            closeButton.addEventListener( 'click', () => {
                pluginEditorModal.style.display = 'none';
            } );
        }
    } );
} )( window.wp );
