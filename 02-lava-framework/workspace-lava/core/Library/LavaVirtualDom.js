var old;

function newEl(type, {tagName, attrs,  children, text, event, model, style}) {
    // grow dom tree
    if(type === 'text') {
        return {
            type,
            text,
        }
    }
    if (type === 'domElement') {
        if(Object.prototype.toString.call(children) === '[object Array]') {
        return {
            type,
            style,
            event,
            model,
            tagName,
            attrs,
            children,
        }
    }
    return {
        type,
        style,
        event,
        model,
        tagName,
        attrs,
        children: children === undefined ? [] : [children],
    }
    }

}


function assignAtters(el, attrs){
    for (let [k, v] of Object.entries(attrs)) {
        el.setAttribute(k, v);
    }
}
function addStyles(el, style){

    const styleProperties = [
        'padding', 'margin', 'background', 'color', 'width',
        'height', 'justifyContent', 'display', 'border', 'cursor', 'alignItems'
    ];
    
    styleProperties.forEach(property => {
        if (style[property] !== undefined) {
            el.style[property] = style[property];
        }
    });
    
    function applyResponsiveStyles() {
        if (window.matchMedia('(max-width: 480px)').matches) {
            if (style.mobile !== undefined) addStyles(el, style.mobile);
        } else if (window.matchMedia('(max-width: 800px)').matches) {
            if (style.tablet !== undefined) addStyles(el, style.tablet);
        } else if (window.matchMedia('(max-width: 1440px)').matches) {
            if (style.laptop !== undefined) addStyles(el, style.laptop);
        } else if (window.matchMedia('(max-width: 2560px)').matches || window.innerWidth > 2560) {
            if (style.desktop !== undefined) addStyles(el, style.desktop);
        }
    }
    window.addEventListener('resize', applyResponsiveStyles);
    applyResponsiveStyles();
    
}
function render (vNode) {
    if(vNode !== undefined){
        if(vNode.type === 'text') {
            return document.createTextNode(vNode.text);
        }
        // create parent element
        let el = document.createElement(vNode.tagName);
    
        // assign attributes
        assignAtters(el, vNode.attrs);
    
        // add styles to element
        if(vNode.style !== undefined){
            addStyles(el, vNode.style);
        }
    
        // add click event for buttons
        if(vNode.tagName === 'button' && vNode.event.click !== undefined){
            el.addEventListener('click', function(e) {
                vNode.event.click();
            });
        }
    
        // create model from input
        if(vNode.tagName === 'input' && typeof vNode.model === 'object'){
            vNode.model.model = el;
            el.addEventListener('input', function (e){
                vNode.model.val = this.value;
            })
        }
    
        // append chile element on parent
        if(vNode.children.length !== 0) {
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
}

function mount (vNode) {
    document.getElementById('app').replaceWith(vNode);
}

// get dom element by here node postion for apply updates
function getPath(arr){
    let base = document.getElementById('app');

    if(arr.length !== 0){
        for(let path of arr){
            base = base.childNodes[path];
        }
    }

    return base;
}

let updateTodo = [];

function update(oldTree, newTree, base = [], isRoot = true){


    if(oldTree.type === 'text' && newTree.type === 'text'){
        if(oldTree.text !== newTree.text){
            updateTodo.push({
                el: getPath(base),
                type: 'text',
                new: newTree.text
            });
        }
    }else{
        // check tagName
        if(oldTree.tagName !== newTree.tagName){
            updateTodo.push({
                el: getPath(base),
                type: 'el',
                new: render(newTree)
            });
        }else{
            // check atters
            if(Object.entries(oldTree.attrs).length === Object.entries(newTree.attrs).length){
                let c = 0;
                for(let [k, v] of Object.entries(oldTree.attrs)){

                    attr = Object.entries(newTree.attrs)[c];

                    if(attr[0] !== k || attr[1] !== v){
                        assignAtters(getPath(base), newTree.attrs);
                        break;
                    }
                    c++;
                }

            }else{
                assignAtters(getPath(base), newTree.attrs);
            }
            
            // check styles 
            // if(oldTree.style !== undefined || newTree.style !== undefined){
            //     let c = 0;
            // for(let [k, v] of Object.entries(oldTree.style)){

            //     style = Object.entries(newTree.style)[c];

            //     if(style[0] !== k || style[1] !== v){
            //         addStyles(getPath(base), newTree.style);
            //         console.log('111');
            //         break;
            //     }
            //     c++;
            // }
            // }

            // check styles with ai code !
            function deepEqual(obj1, obj2) {
                if (obj1 === obj2) return true;
                if (typeof obj1 !== 'object' || typeof obj2 !== 'object' || obj1 == null || obj2 == null) return false;
            
                let keys1 = Object.keys(obj1);
                let keys2 = Object.keys(obj2);
            
                if (keys1.length !== keys2.length) return false;
            
                for (let key of keys1) {
                    if (!keys2.includes(key) || !deepEqual(obj1[key], obj2[key])) return false;
                }
            
                return true;
            }
            
            if (oldTree.style !== undefined || newTree.style !== undefined) {
                const oldStyleKeys = Object.keys(oldTree.style);
                const newStyleKeys = Object.keys(newTree.style);
            
                const allKeys = new Set([...oldStyleKeys, ...newStyleKeys]);
            
                for (let key of allKeys) {
                    if (!deepEqual(oldTree.style[key], newTree.style[key])) {
                        addStyles(getPath(base), newTree.style);
                        break;
                    }
                }
            }
            
            // check children
            let i = 0;
            let node = 0;
            let rootEl = base;

            while(true){
                if(oldTree.children[i] === undefined && newTree.children[i] === undefined){
                    break;
                }

                if(oldTree.children[i] !== undefined && newTree.children[i] !== undefined){
                    if(oldTree.children[i].type !== 'text' || newTree.children[i].type !== 'text'){
                        rootEl.push(node);
                        update(oldTree.children[i], newTree.children[i], rootEl, false);
                        rootEl.pop();
                        node++;
                    }else{
                        update(oldTree.children[i], newTree.children[i], base, false);
                    }
                }else{
                    if(oldTree.children[i] === undefined ){
                        updateTodo.push({
                            el: getPath(base),
                            type: 'add',
                            new: render(newTree.children[i])
                        });
                    }
                    if(newTree.children[i] === undefined ){
                        updateTodo.push({
                            el: getPath(base),
                            type: 'rm',
                            new: getPath(base).childNodes[i]
                        });
                    }
                }
                
                i++;
            }
        }
    }

    if(isRoot){

        for(let todo of updateTodo){
            if(todo.type === 'text'){
                todo.el.textContent = todo.new;
            }else if(todo.type === 'el'){
                todo.el.replaceWith(todo.new);
            }else if(todo.type === 'add'){
                todo.el.appendChild(todo.new);
            }else if(todo.type === 'rm'){
                todo.el.removeChild(todo.new);
            }
        }
        updateTodo = [];
    }

    old = newTree;

}

   
function doUpdate(){
    update(old, mainStage());
}

function ref(val, model){
    return new Proxy({val, model: model === undefined? null : model, push:
        function (item){
            this.val.push(item);
            this.val = [...this.val];
        }
    },{
        set: function (t, k, v){
            if(k === 'model'){
                t.model = v;
            }
            if(k === 'val'){
                t.val = v;
                if(t.model !== null){
                    t.model.value = v;
                }
                doUpdate();
            }
        }
    });;
}

