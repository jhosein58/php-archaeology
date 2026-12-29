function Router(arr, err){
    for(let route of arr){
        if(window.location.pathname === route.path){
            return route.view();
        }
    }
    if(err === undefined){
        return P({
            child: Text('404')
        });
    }else{
        return err();
    }
}
function changeRoute(path){
    let stateObj = { id: "100" };
    window.history.pushState(stateObj, "Lava", path);
    update(old, mainStage());
}
function getRoute(){
    return window.location.pathname;
}