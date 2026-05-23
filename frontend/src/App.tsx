import {useEffect, useState } from 'react'
import './App.css'
import axios from "axios"


interface User {
  id : number 
  nom : string
  age : number
  email : string
  phone : string
  adresse : string
}


type Method = "OFFSET" | "CURSOR" ;


function App() {
  const [users,setUsers] = useState<User[]>([]) ;

  const [nextCursor,setNextCursor] = useState(null) ;
  const [prevCursor,setPrevCursor] = useState(null) ;

  const [currentPage,setCurrentPage] = useState(0) ;
  const [perPage,setPerPage] = useState(200) ;

  const [time,setTime] = useState(0) ;

  const [totalPages,setTotalPages] = useState(1) ;

  const [method,setMethod] = useState<Method>("OFFSET") ;

  const [pageInput,setPageInput] = useState(0) ;

  const baseUrl = "http://localhost:8000/api/" ;



  const visibleNumbers = 10 ;
  const startPage = Math.max(0,currentPage - Math.floor(visibleNumbers/2)) ;
  const endPage = Math.min(totalPages,startPage + visibleNumbers) ;




  const loadWithOffset = async(page : number) => {

    const url = baseUrl + `users-offset?page=${page}&perPage=${perPage}`

    const res = await axios.get(url) ;

    setUsers(res.data.data) ;

    setTime(res.data.time) ;

    setTotalPages(res.data.totalPages) ;

    setNextCursor(res.data.nextCursor) ;

    setPrevCursor(res.data.prevCursor) ;

  } ;

  const loadWithNextCursor = async(skip : number)=>{

    const url = baseUrl + `users-cursor/next?cursor=${nextCursor}&skip=${skip}&perPage=${perPage}` ;

    const res = await axios.get(url) ;

    setUsers(res.data.data) ;

    setTime(res.data.time) ;

    setTotalPages(res.data.totalPages) ;

    setNextCursor(res.data.nextCursor) ;

    setPrevCursor(res.data.prevCursor) ;
  }

  const loadWithPrevCursor = async(skip : number)=>{

    const url = baseUrl + `users-cursor/prev?cursor=${prevCursor}&skip=${skip}&perPage=${perPage}` ;

    const res = await axios.get(url) ;

    setUsers(res.data.data) ;

    setTime(res.data.time) ;

    setTotalPages(res.data.totalPages) ;

    setNextCursor(res.data.nextCursor) ;

    setPrevCursor(res.data.prevCursor) ;
  }



  const handlePageChange = (newPage : number)=>{


    if ( method === "OFFSET" ){
      loadWithOffset(newPage) ;
    }


    else if( newPage > currentPage ){
      loadWithNextCursor(newPage - currentPage - 1) ;
    }


    else {
      loadWithPrevCursor(currentPage - newPage - 1) ;
    }



    setCurrentPage(newPage) ;


  }

  useEffect(()=>{
    handlePageChange(0) ;
  },[]) ;


  return (
    <>

      <h3>Execution time : {time} ms</h3>


      <button className='mode' onClick={() => setMethod("OFFSET")} style={{fontWeight : method == "OFFSET" ? 'bold' : 'normal'}}>
        OFFSET
      </button>

      <button className='mode' onClick={() => setMethod("CURSOR")} style={{fontWeight : method == "CURSOR" ? 'bold' : 'normal'}}>
        CURSOR
      </button>


      <table>
        <thead>
          <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Age</th>
            <th>email</th>
            <th>numero</th>
            <th>Adresse</th>
          </tr>
        </thead>
        <tbody>
          {
            users.slice(0, 7).map( user => 
              <tr key={user.id}>
                <td>{user.id}</td>
                <td>{user.nom}</td>
                <td>{user.age}</td>
                <td>{user.email}</td>
                <td>{user.phone}</td>
                <td>{user.adresse}</td>
              </tr>
            )
          }
        </tbody>
        
      </table>

      <div className="pagination">


        {Array.from({length : endPage - startPage },(_,i)=>{
          const pageNumber = startPage + i ;
          return (
            <button key={pageNumber} 
              onClick={()=>handlePageChange(pageNumber)} 
              style={{fontWeight : pageNumber == currentPage ? 'bold':'normal'}} >
                {pageNumber + 1}

            </button>
          )
        })}


      </div>

      <input type='number' placeholder="Go to page..." onChange={(e)=>setPageInput(Number(e.target.value))}></input>
      <button id='GoButton' onClick={()=>handlePageChange(pageInput-1)}>Go</button>

    </>
  )
}

export default App
