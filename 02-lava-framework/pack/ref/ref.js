export default function (val){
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