let paso = 1;
const pasoInicial = 1;
const pasoFinal = 3;

    const cita = {
        id = '', 
        nombre = '',
        fecha = '',
        hora = '',
        servicios : []

    }

    document.addEventListener('DOMContentLoaded', function(){
        iniciarApp();
    });




    function iniciarApp(){
        mostarSeccion(1); //muestra el tabs de servicios cuando se inicia la seccion
        tabs(); //cambia la seccion cuando se presionen los tabs
        botonesPaginador(); //cambia de seccion  con el paguinador de la parte inferior
        paginaAnterior();
        paginaSiguiente();

        consultarAPI();//Consulta la api en el backend de PHP
        idCliente();//asigna el id del cliente  que traemos de la seccion 
        nombreCliente();//asigna el nombre del cliente este lo traemos de nuestra seccion 
        seleccionarFecha();//añade fecha de la cita
        seleccionarHora();//añade la hora de la cita
        mostrarResumen();//muestra el resumen de la cita

    }

    function  mostarSeccion(){

        //eliminamos la selecion anterios
        const seccionAnterior = document.querySelector('.mostrar');
        if(seccionAnterior){
            seccionAnterior.classList.remove('mostrar');
        }
    

        //seleccionar la seccion segun el paso que hemos dado click
        const seccion = document.querySelector(`#paso-${paso}`);
        seccion.classList.add('mostrar');

        //Quita la clase de Actual
        const tabAnterior = document.querySelector('.actual');
        if(tabAnterior){
            tabAnterior.classList.remove('actual');
        }

        //Resaltar el Tabs actual
        const tab = document.querySelector(`[data-paso="${paso}"]`);
        tab.classList.add('actual');
        
    }

    function tabs(){
        const botones = document.querySelectorAll('.tabs button');

        botones.forEach( boton => {
            boton.addEventListener('click', function (e){
                //guardar este codigo esta parte me permite por medio de un evento elegir un dato segun yo lo aya configurado al crar el atributi el atributo relacionado es data-el nombre que le queramos dar a ese atributo "e.target.dataset.paso"
                paso = parseInt(e.target.dataset.paso);

                mostarSeccion();
                botonesPaginador();
            })
        });

    }

    function botonesPaginador(){
        const paginaAnterior = document.querySelector('#anterior');
        const paginaSiguiente = document.querySelector('#siguiente');

        if( paso === 1){
            paginaAnterior.classList.add('ocultar');
            paginaSiguiente.classList.remove('ocultar');
        }else if( paso === 3){
            paginaAnterior.classList.remove('ocultar');
            paginaSiguiente.classList.add('ocultar');
            mostrarResumen();
        }else{
            paginaAnterior.classList.remove('ocultar');
            paginaSiguiente.classList.remove('ocultar');
        }

        mostarSeccion();
    }


    function paginaAnterior(){
        paginaAnterior = document.querySelector('#anterior');
            paginaAnterior.addEventListener('click', function(e){
                e.preventDefault();

                if( paso <= pasoInicial) return;
                paso--; 
                botonesPaginador();
            });

    }


    function paginaSiguiente(){
        paginaSiguiente = document.querySelector('#siguiente');
            paginaSiguiente.addEventListener('click', function(e){
                e.preventDefault();

                if( paso >= pasoFinal) return;
                paso++; 
                botonesPaginador();
            });
    }

    async function consultarAPI(){
        try {
            const url = `${location.origin}/api/servicios`;
            const resultado = await fetch(url);
            const servicios = await resultado.json();
            mostrarServicios(servicios);
        } catch (error) {
            console.log(error);
        }
    }

    function mostrarServicios(servicios){
    
        
        servicios.forEach( servicio => {
            const {id, nombre, precio} = servicio;
            const nombreServicio = document.createElement('P');
            nombreServicio.classList.add('nombre-servicio');
            nombreServicio.textContent = nombre;

            const precioServicio = document.createElement('P');
            precioServicio.classList.add('precio-servicio');
            precioServicio.textContent = `$${precio}`;

            const servicioDiv = document.createElement('DIV');
            servicioDiv.classList.add('servicio');
            servicioDiv.dataset.idServicio = id;
            servicioDiv.onclick = function(){
                seleccionarServicio(servicio);
            } 
        

            servicioDiv.appendChild(nombreServicio); 
            servicioDiv.appendChild(precioServicio);
            
            document.querySelector('#servicios').appendChild(servicioDiv);

            
        });
    }
    
    function seleccionarServicio(servicio){
        const { id } = servicio;
        const { servicios } = cita;
        //identifica el elemento al que se le da click
        const divServicio = document.querySelector(`[data-id-servicio="${id}"]`);

        //comprobar si ya esta agragado y quitar la selecion
        if(servicios.some(agregado => agregado.id === id)){

            cita.servicios =servicios.filter(agregado => agregado.id !== id);
            divServicio.classList.remove('seleccionado');

        }else{
            
            cita.servicios = [...servicios, servicio];
            divServicio.classList.add('seleccionado');
           
        }
    }

    function idCliente() {
        cita.id = document.querySelector('#id').value;
    }

    function nombreCliente() {
        cita.nombre = document.querySelector('#nombre').value;
       
    }
 
    function seleccionarFecha(){
        const inputFecha = document.querySelector('#fecha');

        inputFecha.addEventListener('input', function(e){
            
            const dia = new Date(e.target.value).getUTCDay();
            
            if( [6,0].includes(dia)){
                e.target.value = '';
                mostrarAlerta('Fines de semana no permitidos','error','.formulario');
            }else{
                cita.fecha = e.target.value;
            }
        });
    }
/*
function seleccionarHora() {
    const selectHora = document.querySelector('#hora');
    const inicio = 10;
    const fin = 18;

    let opciones = '<option value="" disabled selected>-- Seleccione --</option>';

    for (let h = inicio; h <= fin; h++) {
        const horaFormato = h.toString().padStart(2, '0');
        opciones += `<option value="${horaFormato}:00">${horaFormato}:00</option>`;
        if (h < fin) {
            opciones += `<option value="${horaFormato}:30">${horaFormato}:30</option>`;
        }
    }
    
    selectHora.innerHTML = opciones;

    // Escuchamos el cambio para llenar el objeto cita
selectHora.addEventListener('change', function(e) {
    const [horas, minutos] = e.target.value.split(':');
    
    // 1. Usamos la fecha que el usuario ya eligió (cita.fecha) 
    // en lugar de "new Date()" (que es hoy)
    const fechaHora = new Date(cita.fecha); 
    
    // 2. Ahora sí, ajustamos solo las horas y minutos sobre esa fecha
    fechaHora.setHours(parseInt(horas), parseInt(minutos), 0, 0);

    // 3. Lo guardamos
    cita.hora = fechaHora;

    console.log('Ahora la hora coincide con la fecha elegida:', cita);
}); 
                           
}*/


    
    function seleccionarHora(){
        const inputHora = document.querySelector('#hora' );
        inputHora.addEventListener('input', function(e){

            const horaCita =  e.target.value;
            const hora = horaCita.split(":")[0];

            if(hora < 10 || hora > 18){
                e.target.value = '';
                mostrarAlerta('Hora no Valida','error','.formulario')
            }else{
                cita.hora = e.target.value;
            }            
        });
        
    }

    function mostrarAlerta(mensaje, tipo, elemento ,desaparece = true){
       //previene que se genere mas de 1 alerta 
        const alertaPrevia = document.querySelector('.alerta');
        
       
        if(alertaPrevia){
            alertaPrevia.remove();
        }

        //script para crear la alerta
        const alerta = document.createElement('DIV');
        alerta.textContent = mensaje;
        alerta.classList.add('alerta', tipo);
        
        document.querySelector(elemento).appendChild(alerta);
      
        // elimina la alerta

        if(desaparece){

            setTimeout(() => {
            alerta.remove();
            }, 3000);

        }
        
    }

    function mostrarResumen(){
        const resumen = document.querySelector('.contenido-resumen');
       
        //limpiear el resumen
        while (resumen.firstChild) {
            resumen.removeChild(resumen.firstChild);
        }

        if(Object.values(cita).includes('') || cita.servicios.length === 0){
            mostrarAlerta('Faltan datos o servicios para generar la cita','error','.contenido-resumen', false);
            return;
        }
        
        
        const { nombre , fecha, hora, servicios } = cita;
        let precioTotal = 0;
        
        //heading para servicios en resumen
        const headingServicios = document.createElement('H3');
        headingServicios.textContent = 'Resumen de Servicios';
        resumen.appendChild(headingServicios);

        //iterando los servicios y mostrandolo por pantalla
        servicios.forEach(servicio => {
            const {id, precio, nombre} = servicio;

            const contenedorServicio = document.createElement('DIV');
            contenedorServicio.classList.add('contenedor-servicio');
            
            const textoServicio = document.createElement('P');
            textoServicio.textContent = nombre;

            const precioServicio = document.createElement('P');
            precioServicio.innerHTML = `<span>Precio:</span> $${precio}`;

            contenedorServicio.appendChild(textoServicio);
            contenedorServicio.appendChild(precioServicio);

            resumen.appendChild(contenedorServicio);
            
            // La forma más segura para manejar dinero (decimales)
            precioTotal += parseFloat(precio);  

        })

        const headingDatos = document.createElement('H3');
        headingDatos.textContent = 'Resumen de cita';
        resumen.appendChild(headingDatos);

        const nombreCliente = document.createElement('P');
        nombreCliente.innerHTML = `<span>Nombre: </span> ${nombre}`;

        //formatiar fecha para que se vea mas amigable
        const fechaObj = new Date(fecha);
        const mes = fechaObj.getMonth();
        const dia = fechaObj.getDate() + 2;
        const year = fechaObj.getFullYear();

        const opciones = { weekday: 'long', year:'numeric', month:'long', day:'numeric'}
        const fechaUTC = new Date(Date.UTC(year, mes, dia));
        const fechaFormateada = fechaUTC.toLocaleDateString('es-VE',opciones);

        //formatear fecha 
        const fechaCita = document.createElement('P');
        fechaCita.innerHTML = `<span>Fecha: </span> ${fechaFormateada}`;
        
        const horaCita = document.createElement('P');
        horaCita.innerHTML = `<span>Fecha: </span> ${hora} Horas`;

         const montoTotal = document.createElement('P');
        montoTotal.innerHTML = `<span>Monto total : </span> $${precioTotal}`;

        //boton para crear la cita 
        const botonReservar = document.createElement('BUTTON');
        botonReservar.classList.add('boton');
        botonReservar.textContent = 'Generar Cita';
        botonReservar.onclick = reservarCita; 

        resumen.appendChild(nombreCliente);
        resumen.appendChild(fechaCita);
        resumen.appendChild(horaCita);
        resumen.appendChild(montoTotal);
        
        resumen.appendChild(botonReservar);
    }

    async function reservarCita(){
            const{nombre, fecha, hora, servicios,id } = cita;
            const serviciosId = servicios.map(servicio => servicio.id);
          
            const datos = new FormData();
           
            datos.append('fecha', fecha);
            datos.append('hora', hora);
             datos.append('usuarioId', id);
            datos.append('servicios', serviciosId);

            //esta formada [...datos] nos permite crear una copia de datos y asi poder ver si contenido de lo contrario no va a mostrar su contenido 
           // console.log([...datos]);

           try {
                const url = `${location.origin}/api/citas`;
                
                const respuesta =await fetch(url,{
                    method:'POST',
                    body:datos
                });
                
                const resultado = await respuesta.json();
              

                if(resultado.resultado){
                    Swal.fire({
                        icon: "success",
                        title: "Cita Creada",
                        text: "Tu cita fue creada correctamente",
                        button: 'OK'
                    }).then(() => {

                        setTimeout(() => {
                             window.location.reload();
                        }, 1000);
                       
                    })
                }
           } catch (error) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Hubo un error al guardar la cita",
                });
           }
            

    }