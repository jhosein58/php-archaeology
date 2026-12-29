function newEl(type, {tagName, attrs,  children, text, event, model}) {
    // grow dom tree
    if(type === 'text') {
        return {
            type,
            text,
        }
    }
    if (type === 'domElement') {
        return {
            type,
            event,
            model,
            tagName,
            attrs,
            children,
        }
    }

}
function render (vNode) {
    if(vNode.type === 'text') {
        return document.createTextNode(vNode.text);
    }
    // create parent element
    let el = document.createElement(vNode.tagName);

    // assign attributes
    for (let [k, v] of Object.entries(vNode.attrs)) {
        el.setAttribute(k, v);
    }

    // add click event for buttons
    if(vNode.tagName === 'button' && vNode.event.click !== undefined){
        el.addEventListener('click', function(e) {
            vNode.event.click();
        });
    }

    // create model from input
    if(vNode.tagName === 'input' && typeof vNode.model === 'object'){
        el.addEventListener('input', function (e){
            vNode.model.val = this.value;
        })
    }

    // append chile element on parent
    if(vNode.children !== undefined) {
        if(Object.prototype.toString.call(vNode.children) === '[object Array]') {
            for (let child of vNode.children) {
                el.appendChild(render(child));
            }
        }else {
            el.appendChild(render(vNode.children));
        }

    }

    return el;
}

function mount (vNode) {
    document.getElementById('app').replaceWith(vNode);
}


function getDiff(oldTree, newTree){
    if(oldTree.type !== newTree.type){
        return {
            tree: newTree
        }
    }
    if(oldTree.tagName !== newTree.tagName){
        return {
            tree: newTree
        }
    }
    return getDiff(oldTree.children, newTree.child)

}

function ref(val){
    return new Proxy({val},{
        set: function (t, k, v){
            if(k === 'val'){
                t.val = v;
               // mount(render(mainStage()));
               console.log('1111');
            }
        }
    })
}