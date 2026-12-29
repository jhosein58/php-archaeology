function LavaApplication({Body, style}) {
    return newEl('domElement',{
        tagName: 'div',
        style,
        attrs: {
            id: 'app',
        },
        children: Body
    });
}
function BoxStyle({
    mobile, tablet, laptop, desktop,
//  -------------------------------

    padding, margin, background, color, width, height, justifyContent, 
    display, border, cursor, alignItems
}){
    return {
        mobile,
        tablet,
        laptop,
        desktop,
//      -------

        padding,
        margin,
        background,
        color,
        width,
        height, 
        justifyContent,
        alignItems,
        display, 
        border,
        cursor,
    };
}
function Col ({child, style}) {
    return newEl('domElement',{
        tagName: 'div',
        style,
        attrs: {
            class: 'Col',
        },
        children: child
    });
}
function Row ({child, style}) {
    return newEl('domElement',{
        tagName: 'div',
        style,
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
function Input ({placeholder, model, style}) {
    return newEl('domElement',{
        tagName: 'input',
        model,
        style,
        attrs: {
            type: 'text',
            class: 'textInput',
            placeholder: placeholder === undefined ? '' : placeholder,
        },
    });
}
function Button ({child, event, style}) {
    return newEl('domElement',{
        tagName: 'button',
        style,
        attrs: {
            class: 'Button',
        },
        event: {
            click: event === undefined ? undefined : event.click
        },
        children: child
    });
}
function Box ({child, width, height, style}) {
    return newEl('domElement',{
        tagName: 'div',
        style,
        attrs: {
            class: 'Box',
            style: 'width:' + width + 'px; height:' + height + 'px;'
        },
        children: child
    });
}
function P ({child, style}) {
    return newEl('domElement',{
        tagName: 'p',
        style,
        attrs: {
            class: 'P',
        },
        children: child
    });
}
function TopBar({child, style}){
    return newEl('domElement',{
        tagName: 'div',
        style,
        attrs: {
            class: 'TopBar',
        },
        children: child
    });
}
function map(list, func){
    let map = [];
    
    for(let op of list){
        let far = {};
        for(let ar of Object.entries(op)){
            far[ar[0]] = ar[1];
        }
        map.push(func(far));
    }
    return map;
}
function Container({child, style}){
    return newEl('domElement',{
        tagName: 'div',
        style,
        attrs: {
            class: 'Container',
        },
        children: child
    });
}