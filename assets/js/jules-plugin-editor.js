( function ( wp ) {
    const { domReady } = wp;
    const { createElement, render } = wp.element;

    domReady( function () {
        const editor = document.querySelector( '.plugin-editor-codemirror' );
        if ( ! editor ) {
            return;
        }

        const julesIcon = createElement(
            'div',
            {
                className: 'jules-plugin-editor-icon',
                style: {
                    position: 'fixed',
                    bottom: '20px',
                    right: '20px',
                    width: '50px',
                    height: '50px',
                    backgroundColor: '#0073aa',
                    borderRadius: '50%',
                    cursor: 'pointer',
                    display: 'flex',
                    justifyContent: 'center',
                    alignItems: 'center',
                    zIndex: 9999,
                },
                onClick: () => {
                    const modal = document.getElementById( 'jules-plugin-editor-modal' );
                    if ( modal ) {
                        modal.style.display = 'block';
                    }
                },
            },
            createElement(
                'span',
                {
                    className: 'dashicons dashicons-star-filled',
                    style: {
                        color: '#fff',
                        fontSize: '30px',
                    },
                }
            )
        );

        const julesContainer = document.createElement( 'div' );
        editor.parentNode.insertBefore( julesContainer, editor.nextSibling );
        render( julesIcon, julesContainer );

        window.julesScanCode = () => {
            const code = document.getElementById( 'newcontent' ).value;
            const resultsContainer = document.getElementById( 'jules-scan-results' );
            resultsContainer.innerHTML = 'Scanning...';

            wp.apiFetch( {
                path: '/jules/v1/scan-code',
                method: 'POST',
                data: { code },
            } ).then( ( results ) => {
                resultsContainer.innerHTML = results;
            } );
        };
    } );
} )( window.wp );
