import{i as o,s as r,a as n}from"./main.js";const d=document.querySelector("#btn-load-more");d.addEventListener("click",()=>{p()});var c=[{id:2,content:"Lorem ipsum dolor sit amet consectetur."},{id:3,content:"Commodi accusantium nesciunt autem quae aperiam."},{id:4,content:"Totam dignissimos voluptatem obcaecati perspiciatis mollitia."},{id:5,content:"Velit dolorum sit incidunt sed temporibus."}];function p(){var i=document.querySelector("#member-portfolios");if(!i){console.error("Grid portfolios element not found.");return}c.forEach(t=>{var s=`
                <article class="flex flex-col group">
                    <figure class="relative aspect-[4/3] rounded overflow-clip shrink-0">
                        <a href="javascript:;" data-modal-target="modal-portfolio-${t.id}">
                            <img src="https://www.4visionmedia.com/storage//filemanager/project/website-iisia.jpg" alt="" class="size-full object-cover scale-105 transition-transform duration-700 ease-custom group-hover:scale-100">
                            <div class="absolute inset-0 flex flex-col items-start justify-between p-4">
                                <div class="inline-flex ml-auto">
                                    <div class="btn btn-icon btn-primary | max-lg:[clip-path:inset(0%_round_theme('borderRadius.DEFAULT'))]" data-btn-square>
                                        <svg class="icon icon-stroke icon-up-right | max-lg:!translate-x-0 max-lg:!translate-y-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.0053 6L18 6.00024L18 12.962" stroke="#141B34" stroke-width="1.5"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="badge badge-dark">
                                    <span>Application</span>
                                </div>
                            </div>
                        </a>
                    </figure>
                    <div class="relative p-4">
                        <a href="javascript:;" class="flex flex-col gap-2" data-modal-target="modal-portfolio-${t.id}">
                            <ul class="flex items-center justify-between">
                                <li class="inline-flex items-center">
                                    <h6 class="text-[11px] text-dark-500">2024</h6>
                                </li>
                            </ul>
                            <h5 class="text-sm font-bold tracking-tight text-balance line-clamp-2">${t.content}</h5>
                        </a>
                    </div>
                </article>
            `,l=`
                <div class="relative w-full h-dvh flex flex-col pointer-events-none">
                    <div class="max-h-full flex flex-col pt-[var(--space-header)] mt-auto shrink-0 | lg:py-16 lg:my-auto">
                        <div class="grow flex flex-col max-w-screen-2xl mx-auto | lg:px-8 | xl:px-8 | 2xl:px-0">
                            <div class="max-h-full grid gap-4 | lg:grid-cols-12">
                                <div class="max-h-full grid-item col-span-full | lg:col-span-6 lg:col-start-4">
                                    <div class="max-h-full flex flex-col relative bg-dark-100 rounded-t-md pointer-events-auto | lg:rounded-md lg:pt-0 | dark:bg-dark-900" data-modal-content>
                                        <div class="absolute top-0 right-0 p-1.5 z-10">
                                            <button type="button" class="btn btn-xs btn-icon btn-dark | dark:btn-white" data-nav-hover data-modal-hide>
                                                <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M19.0005 4.99988L5.00045 18.9999M5.00045 4.99988L19.0005 18.9999" stroke="#141B34" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="flex flex-col pt-4 shrink-0 | lg:pt-0">
                                            <div class="py-4 px-3 | lg:p-8 lg:pr-10">
                                                <div class="flex flex-col items-start gap-4">
                                                    <div class="badge badge-dark | dark:badge-white">
                                                        <span>Application</span>
                                                    </div>
                                                    <h5 class="text-3xl font-title font-bold tracking-tight uppercase leading-none text-balance">${t.content}</h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grow max-h-full overflow-auto" data-lenis-prevent>
                                            <div class="py-4 px-3 | lg:p-8">
                                                <div class="grid gap-6 gap-y-8 | lg:grid-cols-12">
                                                    <div class="grid-item col-span-full | lg:col-span-6">
                                                        <div class="flex flex-col gap-2">
                                                            <h6 class="text-[11px] text-dark-400 truncate">Client.</h6>
                                                            <h5 class="text-sm font-bold tracking-tight text-balance">${t.content}</h5>
                                                        </div>
                                                    </div>
                                                    <div class="grid-item col-span-full | lg:col-span-6">
                                                        <div class="flex flex-col gap-2">
                                                            <h6 class="text-[11px] text-dark-400 truncate">Project Schedule.</h6>
                                                            <h5 class="text-sm font-bold tracking-tight text-balance">Feb 2022 - March 2022</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="py-4 px-3 | lg:p-8">
                                                <article class="post-entry">
                                                    <img src="https://www.4visionmedia.com/storage//filemanager/project/website-iisia.jpg" alt="">
                                                    <h5>${t.content}</h5>
                                                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Fuga vero voluptatem sequi neque ipsum voluptate excepturi aut eius modi rerum nostrum quo magnam fugiat possimus nulla maiores atque itaque asperiores, rem unde sed? Unde itaque non iste illo. Quos, illo!</p>
                                                    <p>Blanditiis adipisci inventore ipsum. Ea, accusantium perspiciatis, cupiditate obcaecati fugit eveniet cum aspernatur facere exercitationem a doloribus, perferendis maiores nulla adipisci id? Cumque fugiat blanditiis distinctio officia delectus eum sequi alias iure nostrum corporis minima, quaerat, error quisquam ratione suscipit!</p>
                                                    <p>Distinctio totam maiores voluptates quia aut nobis unde minus blanditiis magni facere, ratione reprehenderit beatae incidunt ullam repellendus aspernatur, alias laudantium commodi at suscipit repellat ex ut molestias? Nemo quia ex tempore nobis eaque nihil quasi placeat, iusto natus ad!</p>
                                                </article>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `,a=document.createElement("div");a.innerHTML=s,a.classList.add("grid-item","col-span-full","|","lg:col-span-6"),i.appendChild(a);var e=document.createElement("div");e.id=`modal-portfolio-${t.id}`,e.setAttribute("data-modal",""),e.classList.add("fixed","top-0","inset-x-0","z-[999]","hidden"),e.innerHTML=l,document.querySelector("#app").appendChild(e)}),o(),r(),n()}
