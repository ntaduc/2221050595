var danhsachvid = [
            {
                id:1,
                ten:"Trăng Hoa Mây Mưa",
                duongdananh:"https://img.youtube.com/vi/Ml-XHwf0zKw/hqdefault.jpg",
                duongdanytb:"https://www.youtube.com/embed/Ml-XHwf0zKw?autoplay=1",
            },
            {
                id:2,
                ten:"Hai Thế Giới full",
                duongdananh:"https://img.youtube.com/vi/3JLDUJJuVGk/hqdefault.jpg",
                duongdanytb:"https://www.youtube.com/embed/3JLDUJJuVGk?autoplay=1",
            },
            {
                id:3,
                ten:"BẠC PHẬN",
                duongdananh:"https://img.youtube.com/vi/WX7dUj14Z00/hqdefault.jpg",
                duongdanytb:"https://www.youtube.com/embed/WX7dUj14Z00?autoplay=1",
            },
            {
                id:4,
                ten:"Mixtape Bình Gold",
                duongdananh:"https://img.youtube.com/vi/TuL8u1bDJuQ/hqdefault.jpg",
                duongdanytb:"https://www.youtube.com/embed/TuL8u1bDJuQ?autoplay=1",
            },
            {
                id:5,
                ten:"MÃI MÃI MỘT TÌNH YÊU" ,
                duongdananh:"https://img.youtube.com/vi/OmdPFuUOG6Y/hqdefault.jpg",
                duongdanytb:"https://www.youtube.com/embed/OmdPFuUOG6Y?autoplay=1",
            }
        ];

        function chonbai(id){
            for (let i=0; i<danhsachvid.length; i++){
                if(danhsachvid[i].id == id){
                    document.getElementsByClassName("video")[0].src = danhsachvid[i].duongdanytb;
                }
            }
        }