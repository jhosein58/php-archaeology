function LavaApplication({Body}) {
    return newEl('domElement',{
        tagName: 'div',
        attrs: {
            id: 'app',
        },
        children: Body
    });
}
function Col ({child}) {
    return newEl('domElement',{
        tagName: 'div',
        attrs: {
            class: 'Col',
        },
        children: child
    });
}
function Row ({child}) {
    return newEl('domElement',{
        tagName: 'div',
        attrs: {
            class: 'Row',
        },
        children: child
    });
}
function Text (text) {
    return newEl('text',{
        text: text,
    });
}
function Input ({placeholder, model}) {
    return newEl('domElement',{
        tagName: 'input',
        model,
        attrs: {
            type: 'text',
            class: 'textInput',
            placeholder: placeholder === undefined ? '' : placeholder,
        },
    });
}
function Button ({child, event}) {
    return newEl('domElement',{
        tagName: 'button',
        attrs: {
            class: 'Button',
        },
        event: {
            click: event.click
        },
        children: child
    });
}
function Box ({child, width, height}) {
    return newEl('domElement',{
        tagName: 'div',
        attrs: {
            class: 'Box',
            style: 'width:' + width + 'px; height:' + height + 'px;'
        },
        children: child
    });
}
function P ({child}) {
    return newEl('domElement',{
        tagName: 'p',
        attrs: {
            class: 'P',
        },
        children: child
    });
}