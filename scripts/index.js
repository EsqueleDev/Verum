let activePost;
function postHTMLMaker(postId, type, userPic, title, content, fileAttach){
    switch (type){
        case "text":
                return `
                    <div class="post" postId="${postId}">
                        <div class="row">
                            <div class="col-2"><img src="${userPic}" class="profile-pic"></div>
                            <div class="col"><h3>Teste</h3><p><i>@username</i></p></div>
                        </div>
                        <h4>${title}</h4>
                        <p>${content}</p>
                        <div class="btn-group theme-secondary post-buttons" role="group">
                            <button type="button" class="btn-outline" data-bs-toggle="drawer" data-bs-target="#sharePostDrawer" onclick="activeShareContainer(${postId})">Compartilhar</button>
                            <button type="button" class="btn-outline" onclick="activePost = ${postId}">Comentar</button>
                            <button type="button" class="btn-outline" data-bs-toggle="drawer" data-bs-target="#savePostDrawer" onclick="activePost = ${postId}">Salvar</button>
                        </div>
                    </div>
                `;
        case "image": 
            return `
                    <div class="post" postId="${postId}">
                        <div class="row">
                            <div class="col-2"><img src="${userPic}" class="profile-pic"></div>
                            <div class="col"><h3>Teste</h3><p><i>@username</i></p></div>
                        </div>
                        <h4>${title}</h4>
                        <center><img src="API/showImage.php?fileId=${fileAttach}" class="post-image"></center>
                        <div class="btn-group theme-secondary post-buttons" role="group">
                            <button type="button" class="btn-outline" data-bs-toggle="drawer" data-bs-target="#sharePostDrawer" onclick="activeShareContainer(${postId})">Compartilhar</button>
                            <button type="button" class="btn-outline" onclick="activePost = ${postId}">Comentar</button>
                            <button type="button" class="btn-outline" data-bs-toggle="drawer" data-bs-target="#savePostDrawer" onclick="activePost = ${postId}">Salvar</button>
                        </div>
                    </div>
                `;
    }
}

function activeShareContainer(postId) {
    const shareText = `Veja este post do Verum`;
    const shareUrl = `https://sexo.com?post=${postId}`;

    const shareContainer = document.getElementById("shareOptions");

    //Whatsapp
    shareContainer.innerHTML = `
        <div class="col"><center>
            <a href="https://api.whatsapp.com/send?text=${shareText}:${shareUrl}" style="text-decoration: none; color: light-dark(var(--bs-gray-975), var(--bs-gray-025));">
                <h1><i class="bi bi-whatsapp"></i></h1>
                <p>Whatsapp</p>
            </a>
        </center></div>
    `;
    
    //Pinterest - https://br.pinterest.com/pin-builder/?url=&description=&is_video=false&media=

    shareContainer.innerHTML += `
        <div class="col"><center>
            <a href="https://br.pinterest.com/pin/create/button/?url=${shareUrl}&description=${shareText}" style="text-decoration: none; color: light-dark(var(--bs-gray-975), var(--bs-gray-025));">
                <h1><i class="bi bi-pinterest"></i></h1>
                <p>Pinterest</p>
            </a>
        </center></div>
    `;

    //Reddit - http://reddit.com/submit?url=&title=

    shareContainer.innerHTML += `
        <div class="col"><center>
            <a href="http://reddit.com/submit?url=${shareUrl}&title=${shareText}" style="text-decoration: none; color: light-dark(var(--bs-gray-975), var(--bs-gray-025));">
                <h1><i class="bi bi-reddit"></i></h1>
                <p>Reddit</p>
            </a>
        </center></div>
    `;

    //Twitter - https://twitter.com/intent/tweet?url=&text=&via=Verum&related=Verum,VerumTrends,VerumPosts

    shareContainer.innerHTML += `
        <div class="col"><center>
            <a href="https://twitter.com/intent/tweet?url=${shareUrl}&text=${shareText}&via=verum_social@&related=Verum,VerumTrends,VerumPosts" style="text-decoration: none; color: light-dark(var(--bs-gray-975), var(--bs-gray-025));">
                <h1><i class="bi bi-twitter-x"></i></h1>
                <p>Twitter</p>
            </a>
        </center></div>
    `;

    //https://www.instagram.com/create/story isso sera util mais tarde
}

async function loadPosts(query) {
    try {
        const postsDataHTTP = await fetch(`API/getpostsuserfeed.php?userId=1&query=${query}`);

        const postsData = await postsDataHTTP.json();

        postsData.forEach(post => {
            document.getElementById("postLoadContainer").innerHTML += 
                postHTMLMaker(post.id, post.type, post.profilePic, post.title, post.content, post.fileAttached);
        });
    } catch (error) {
        console.log(error);
    }
}

loadPosts("recommended")