document.addEventListener('DOMContentLoaded', () => {
    const worksCitedContent = document.querySelector('.essay-works-cited-content');
    const worksCitedLink = document.querySelector('.essay-works-cited-link');

    if(worksCitedContent && worksCitedLink) {
        worksCitedLink.addEventListener('pointerdown', () => {
            if(worksCitedContent.classList.contains('open')) {
                worksCitedContent.style.height = '0px';
                worksCitedContent.classList.remove('open');
            } else {
                requestAnimationFrame(() => {
                    worksCitedContent.style.height = 'auto';
                    const height = worksCitedContent.offsetHeight;
                    worksCitedContent.style.height = '0px';
                    worksCitedContent.style.transition = 'height .15s ease';
                    worksCitedContent.offsetHeight

                    worksCitedContent.style.height = `${height}px`;
                    worksCitedContent.classList.add('open');
                })
            }
        })
    }
})