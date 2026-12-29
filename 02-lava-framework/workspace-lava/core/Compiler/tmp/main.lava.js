import '../core/Library/LavaUi';
import '../core/Library/LavaVirtualDom';

let show = BoxStyle({display: 'block'});
let hide = BoxStyle({display: 'none'});

// اضافه کردن استایل برای وسط‌چین کردن در حالت لپ‌تاپ و دسکتاپ
let centerAlign = {
    display: 'flex',
    justifyContent: 'center',
    alignItems: 'center'
};
let notcenterAlign = {
    display: 'block',
};

let showInDesktop = {
    mobile: hide,
    tablet: show,
    laptop: show,
    desktop: show
};

let showInMobile = {
    mobile: show,
    tablet: hide,
    laptop: hide,
    desktop: hide
};

function mainStage() {
    return Button({
        child: Text('rrrr'),
        event: {
            click: ()=>{
                
                function aaa(){
                    console.log(111);
                    return true;
                }

                console.log(false && aaa());


            }
        }
    })
}
