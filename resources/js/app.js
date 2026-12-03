require('./bootstrap');

import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Underline from '@tiptap/extension-underline';

document.addEventListener('DOMContentLoaded', function () {
    const editorElement = document.querySelector('#tiptap-editor');

    // Only initialize on the document editing page.
    if (!editorElement) return;

    const contentInput = document.querySelector('#document-content');

    let initialContent = null;

    try {
        initialContent = contentInput.value
            ? JSON.parse(contentInput.value)
            : null;
    } catch (error) {
        console.error('Unable to parse document content:', error);
    }

    const editor = new Editor({
        element: editorElement,

        extensions: [
            StarterKit,
            Underline,
        ],

        content: initialContent || {
            type: 'doc',
            content: [
                {
                    type: 'paragraph',
                    content: []
                }
            ]
        },

        onUpdate: ({ editor }) => {
            contentInput.value = JSON.stringify(editor.getJSON());
        },
    });

    // Toolbar actions
    document.querySelectorAll('[data-command]').forEach(button => {
        button.addEventListener('click', function () {
            const command = this.dataset.command;
            const chain = editor.chain().focus();

            switch (command) {
                case 'bold':
                    chain.toggleBold().run();
                    break;

                case 'italic':
                    chain.toggleItalic().run();
                    break;

                case 'underline':
                    chain.toggleUnderline().run();
                    break;

                case 'h1':
                    chain.toggleHeading({ level: 1 }).run();
                    break;

                case 'h2':
                    chain.toggleHeading({ level: 2 }).run();
                    break;

                case 'h3':
                    chain.toggleHeading({ level: 3 }).run();
                    break;

                case 'bullet':
                    chain.toggleBulletList().run();
                    break;

                case 'ordered':
                    chain.toggleOrderedList().run();
                    break;

                case 'paragraph':
                    chain.setParagraph().run();
                    break;
            }
        });
    });

    // Keep JSON content synchronized before form submission.
    document.querySelector('#document-form')
        .addEventListener('submit', function () {
            contentInput.value = JSON.stringify(editor.getJSON());
        });
});
